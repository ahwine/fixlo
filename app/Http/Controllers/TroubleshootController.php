<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\TroubleshootingFlow;
use App\Models\TroubleshootingResult;
use App\Services\ServiceCenterService;
use App\Services\TroubleshootingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TroubleshootController extends Controller
{
    public function __construct(
        private TroubleshootingService $troubleshootingService,
        private ServiceCenterService $serviceCenterService,
    ) {}

    public function index(Request $request): View
    {
        $query = TroubleshootingFlow::where('status', 'published')
            ->with(['deviceCategory', 'device', 'problem'])
            ->withCount('questions');

        if ($request->filled('category')) {
            $query->where('device_category_id', $request->query('category'));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $flows = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = DeviceCategory::where('is_active', true)->orderBy('name')->get();

        return view('troubleshoot.index', compact('flows', 'categories'));
    }

    public function flow(string $flow_slug, Request $request): View|RedirectResponse
    {
        $flow = TroubleshootingFlow::where('slug', $flow_slug)
            ->where('status', 'published')
            ->with(['deviceCategory', 'device', 'problem', 'questions.options'])
            ->firstOrFail();

        if ($request->boolean('restart')) {
            $this->troubleshootingService->restart($flow, $request->integer('device') ?: null);
        }

        if ($request->filled('device')) {
            $this->troubleshootingService->setDeviceContext($flow, $request->integer('device'));
        }

        $question = $this->troubleshootingService->getCurrentQuestion($flow);

        if ($question === null) {
            $state = $this->troubleshootingService->getState($flow);
            $result = $this->troubleshootingService->evaluateResult($flow, $state['answers']);
            if ($result) {
                return redirect()->route('troubleshoot.result', [
                    'flow_slug' => $flow->slug,
                    'result_id' => $result->id,
                ]);
            }
        }

        $state = $this->troubleshootingService->getState($flow);
        $device = $state['device_id'] ? Device::with('brand')->find($state['device_id']) : $flow->device;
        $answeredHistory = $this->troubleshootingService->getAnsweredHistory($flow);
        $totalQuestions = max($flow->questions->count(), 1);
        $currentStepNumber = min(count($answeredHistory) + 1, $totalQuestions);

        return view('troubleshoot.flow', compact(
            'flow',
            'question',
            'device',
            'answeredHistory',
            'totalQuestions',
            'currentStepNumber'
        ));
    }

    public function process(string $flow_slug, Request $request): RedirectResponse
    {
        $flow = TroubleshootingFlow::where('slug', $flow_slug)
            ->where('status', 'published')
            ->firstOrFail();

        $action = $request->input('action', 'next');

        if ($action === 'restart') {
            $this->troubleshootingService->restart($flow, $request->integer('device_id') ?: null);

            return redirect()->route('troubleshoot.flow', ['flow_slug' => $flow->slug]);
        }

        if ($action === 'back') {
            $this->troubleshootingService->stepBack($flow);

            return redirect()->route('troubleshoot.flow', ['flow_slug' => $flow->slug]);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:troubleshooting_questions,id'],
            'option_id' => ['required', 'integer', 'exists:troubleshooting_options,id'],
            'device_id' => ['nullable', 'integer'],
        ], [
            'option_id.required' => 'Silakan pilih salah satu jawaban sebelum melanjutkan.',
        ]);

        if (! empty($validated['device_id'])) {
            $this->troubleshootingService->setDeviceContext($flow, (int) $validated['device_id']);
        }

        $outcome = $this->troubleshootingService->submitAnswer(
            $flow,
            (int) $validated['question_id'],
            (int) $validated['option_id']
        );

        if ($outcome['completed'] && $outcome['result']) {
            return redirect()->route('troubleshoot.result', [
                'flow_slug' => $flow->slug,
                'result_id' => $outcome['result']->id,
            ]);
        }

        if ($outcome['completed']) {
            return back()->with('error', 'Belum ada hasil diagnosa yang tersedia untuk alur ini.');
        }

        return redirect()->route('troubleshoot.flow', ['flow_slug' => $flow->slug]);
    }

    public function result(string $flow_slug, int $result_id): View
    {
        $flow = TroubleshootingFlow::where('slug', $flow_slug)
            ->where('status', 'published')
            ->with(['device.brand', 'deviceCategory', 'problem'])
            ->firstOrFail();

        $result = TroubleshootingResult::where('troubleshooting_flow_id', $flow->id)
            ->where('id', $result_id)
            ->with([
                'causes',
                'guides' => fn ($q) => $q->where('status', 'published')->with(['device.brand', 'steps', 'tools', 'parts']),
            ])
            ->firstOrFail();

        $state = $this->troubleshootingService->getState($flow);
        $device = $state['device_id'] ? Device::with('brand')->find($state['device_id']) : $flow->device;
        $answeredHistory = $this->troubleshootingService->getAnsweredHistory($flow);
        $rankedResults = $this->troubleshootingService->rankedResults($flow);

        $brandCenters = $device?->brand_id
            ? $this->serviceCenterService->search(['brand' => $device->brand_id])->take(3)
            : collect();

        return view('troubleshoot.result', compact(
            'flow',
            'result',
            'device',
            'answeredHistory',
            'rankedResults',
            'brandCenters'
        ));
    }
}
