<?php

namespace App\Services;

use App\Models\Device;
use App\Models\RepairHistory;
use App\Models\TroubleshootingFlow;
use App\Models\TroubleshootingOption;
use App\Models\TroubleshootingQuestion;
use App\Models\TroubleshootingResult;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class TroubleshootingService
{
    public function sessionKey(int $flowId): string
    {
        return "troubleshoot.flow.{$flowId}";
    }

    /**
     * @return array{device_id: int|null, answers: array<int, int>, history: array<int, int>}
     */
    public function getState(TroubleshootingFlow $flow): array
    {
        return session()->get($this->sessionKey($flow->id), [
            'device_id' => null,
            'answers' => [],
            'history' => [],
        ]);
    }

    public function setDeviceContext(TroubleshootingFlow $flow, ?int $deviceId): void
    {
        if ($deviceId === null) {
            return;
        }

        $state = $this->getState($flow);
        $state['device_id'] = $deviceId;
        session()->put($this->sessionKey($flow->id), $state);
    }

    public function getCurrentQuestion(TroubleshootingFlow $flow): ?TroubleshootingQuestion
    {
        $questions = $flow->questions()->with('options')->orderBy('order_index')->get();
        if ($questions->isEmpty()) {
            return null;
        }

        $state = $this->getState($flow);
        $answers = $state['answers'];
        $history = $state['history'];

        if (empty($history)) {
            return $questions->first();
        }

        $lastQuestionId = end($history);
        $lastOptionId = $answers[$lastQuestionId] ?? null;

        if ($lastOptionId !== null) {
            $lastOption = TroubleshootingOption::find($lastOptionId);
            if ($lastOption && $lastOption->next_question_id && ! isset($answers[$lastOption->next_question_id])) {
                $branchQuestion = $questions->firstWhere('id', $lastOption->next_question_id);
                if ($branchQuestion) {
                    return $branchQuestion;
                }
            }
        }

        foreach ($questions as $question) {
            if (! isset($answers[$question->id])) {
                return $question;
            }
        }

        return null;
    }

    /**
     * @return array<int, array{question: TroubleshootingQuestion, option: TroubleshootingOption}>
     */
    public function getAnsweredHistory(TroubleshootingFlow $flow): array
    {
        $state = $this->getState($flow);
        if (empty($state['history'])) {
            return [];
        }

        $questions = $flow->questions()->with('options')->get()->keyBy('id');
        $items = [];

        foreach ($state['history'] as $questionId) {
            $question = $questions->get($questionId);
            $optionId = $state['answers'][$questionId] ?? null;
            if (! $question || ! $optionId) {
                continue;
            }
            $option = $question->options->firstWhere('id', $optionId);
            if ($option) {
                $items[] = [
                    'question' => $question,
                    'option' => $option,
                ];
            }
        }

        return $items;
    }

    /**
     * @return array{completed: bool, result: TroubleshootingResult|null, device_id: int|null}
     */
    public function submitAnswer(TroubleshootingFlow $flow, int $questionId, int $optionId): array
    {
        $question = $flow->questions()->where('id', $questionId)->firstOrFail();
        $option = $question->options()->where('id', $optionId)->firstOrFail();

        $state = $this->getState($flow);
        $state['answers'][$question->id] = $option->id;

        if (! in_array($question->id, $state['history'], true)) {
            $state['history'][] = $question->id;
        }

        session()->put($this->sessionKey($flow->id), $state);

        $nextQuestion = $this->getCurrentQuestion($flow);
        if ($nextQuestion !== null) {
            return [
                'completed' => false,
                'result' => null,
                'device_id' => $state['device_id'],
            ];
        }

        $result = $this->evaluateResult($flow, $state['answers']);
        $deviceId = $state['device_id'] ?? $flow->device_id;

        if ($result && Auth::check()) {
            $resolvedDeviceId = $deviceId && Device::where('id', $deviceId)->exists() ? $deviceId : null;
            RepairHistory::create([
                'user_id' => Auth::id(),
                'device_id' => $resolvedDeviceId,
                'problem_id' => $flow->problem_id,
                'repair_guide_id' => $result->guides()->first()?->id,
                'troubleshooting_result_id' => $result->id,
                'status' => 'completed',
                'notes' => 'Diagnosa: '.$flow->name,
                'completed_at' => now(),
            ]);
        }

        return [
            'completed' => true,
            'result' => $result,
            'device_id' => $deviceId,
        ];
    }

    public function stepBack(TroubleshootingFlow $flow): void
    {
        $state = $this->getState($flow);
        if (empty($state['history'])) {
            return;
        }

        $lastQuestionId = array_pop($state['history']);
        unset($state['answers'][$lastQuestionId]);
        session()->put($this->sessionKey($flow->id), $state);
    }

    public function restart(TroubleshootingFlow $flow, ?int $deviceId = null): void
    {
        $current = $this->getState($flow);
        $preservedDeviceId = $deviceId ?? $current['device_id'];

        session()->put($this->sessionKey($flow->id), [
            'device_id' => $preservedDeviceId,
            'answers' => [],
            'history' => [],
        ]);
    }

    /**
     * Evaluate chosen option weights deterministically against flow results.
     *
     * @param  array<int, int>  $answers
     */
    public function evaluateResult(TroubleshootingFlow $flow, array $answers): ?TroubleshootingResult
    {
        $results = $flow->results()->with(['causes', 'guides'])->get();
        if ($results->isEmpty()) {
            return null;
        }

        $scoreBoard = [];
        $options = TroubleshootingOption::whereIn('id', array_values($answers))->get();

        foreach ($options as $option) {
            if (! is_array($option->weight)) {
                continue;
            }
            foreach ($option->weight as $key => $points) {
                $scoreBoard[$key] = ($scoreBoard[$key] ?? 0) + (float) $points;
            }
        }

        if (empty($scoreBoard)) {
            return $results->first();
        }

        $bestResult = $results->first();
        $bestScore = -1.0;

        foreach ($results as $result) {
            $score = $this->scoreForResult($result, $scoreBoard);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestResult = $result;
            }
        }

        return $bestResult;
    }

    /**
     * @param  array<string, float>  $scoreBoard
     */
    private function scoreForResult(TroubleshootingResult $result, array $scoreBoard): float
    {
        if (isset($scoreBoard[$result->slug])) {
            return $scoreBoard[$result->slug];
        }

        $total = 0.0;
        foreach ($scoreBoard as $key => $points) {
            if (str_contains($result->slug, $key) || str_contains($key, $result->slug)) {
                $total += $points;
            }
        }

        return $total;
    }

    /**
     * Calculate scored breakdown of all results for transparent display.
     *
     * @return Collection<int, array{result: TroubleshootingResult, score: float}>
     */
    public function rankedResults(TroubleshootingFlow $flow): Collection
    {
        $state = $this->getState($flow);
        $answers = $state['answers'];
        $results = $flow->results()->get();

        if ($results->isEmpty()) {
            return collect();
        }

        $scoreBoard = [];
        $options = TroubleshootingOption::whereIn('id', array_values($answers))->get();

        foreach ($options as $option) {
            if (! is_array($option->weight)) {
                continue;
            }
            foreach ($option->weight as $key => $points) {
                $scoreBoard[$key] = ($scoreBoard[$key] ?? 0) + (float) $points;
            }
        }

        return $results->map(fn (TroubleshootingResult $res) => [
            'result' => $res,
            'score' => $this->scoreForResult($res, $scoreBoard),
        ])->sortByDesc('score')->values();
    }
}
