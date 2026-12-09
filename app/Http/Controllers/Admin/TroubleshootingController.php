<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\TroubleshootingFlow;
use App\Models\TroubleshootingOption;
use App\Models\TroubleshootingQuestion;
use App\Models\TroubleshootingResult;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TroubleshootingController extends Controller
{
    public function index(): View
    {
        $items = TroubleshootingFlow::with(['problem', 'deviceCategory', 'device'])
            ->withCount(['questions', 'results'])
            ->latest()
            ->paginate(10);

        return view('admin.troubleshoot.index', compact('items'));
    }

    public function create(): View
    {
        $problems = Problem::orderBy('name')->get();
        $categories = DeviceCategory::orderBy('name')->get();
        $devices = Device::with('category')->orderBy('name')->get();

        return view('admin.troubleshoot.create', compact('problems', 'categories', 'devices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'problem_id' => ['required', 'exists:problems,id'],
            'device_category_id' => ['nullable', 'exists:device_categories,id'],
            'device_id' => ['nullable', 'exists:devices,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $validated['slug'] = SlugGenerator::unique(TroubleshootingFlow::class, $validated['name']);

        $flow = TroubleshootingFlow::create($validated);

        return redirect()->route('admin.troubleshoot.edit', $flow->id)->with('success', 'Alur diagnosa dibuat. Tambahkan pertanyaan, pilihan jawaban, dan hasil diagnosa di bawah.');
    }

    public function edit(int $id): View
    {
        $item = TroubleshootingFlow::with(['questions.options', 'results.guides'])->findOrFail($id);
        $problems = Problem::orderBy('name')->get();
        $categories = DeviceCategory::orderBy('name')->get();
        $devices = Device::with('category')->orderBy('name')->get();
        $guides = RepairGuide::orderBy('title')->get();

        return view('admin.troubleshoot.edit', compact('item', 'problems', 'categories', 'devices', 'guides'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = TroubleshootingFlow::findOrFail($id);

        $validated = $request->validate([
            'problem_id' => ['required', 'exists:problems,id'],
            'device_category_id' => ['nullable', 'exists:device_categories,id'],
            'device_id' => ['nullable', 'exists:devices,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['name'];
        $validated['slug'] = SlugGenerator::unique(TroubleshootingFlow::class, $slugSource, $item->id);

        $item->update($validated);

        return redirect()->route('admin.troubleshoot.edit', $item->id)->with('success', 'Alur diagnosa berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        TroubleshootingFlow::findOrFail($id)->delete();

        return back()->with('success', 'Alur diagnosa berhasil dihapus.');
    }

    public function storeQuestion(Request $request, int $id): RedirectResponse
    {
        $flow = TroubleshootingFlow::findOrFail($id);

        $validated = $request->validate([
            'question_text' => ['required', 'string', 'max:500'],
            'question_type' => ['required', 'in:single_choice,yes_no'],
            'order_index' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $validated['is_required'] = true;

        $flow->questions()->create($validated);

        return back()->with('success', 'Pertanyaan diagnosa ditambahkan.');
    }

    public function destroyQuestion(int $id, int $questionId): RedirectResponse
    {
        TroubleshootingQuestion::where('troubleshooting_flow_id', $id)->findOrFail($questionId)->delete();

        return back()->with('success', 'Pertanyaan diagnosa dihapus.');
    }

    public function storeOption(Request $request, int $id, int $questionId): RedirectResponse
    {
        $question = TroubleshootingQuestion::where('troubleshooting_flow_id', $id)->findOrFail($questionId);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:100'],
            'next_question_id' => ['nullable', 'exists:troubleshooting_questions,id'],
            'target_result_slug' => ['nullable', 'string', 'max:150'],
            'weight_score' => ['nullable', 'integer', 'min:0', 'max:20'],
        ]);

        $weight = null;
        if (! empty($validated['target_result_slug'])) {
            $weight = [
                $validated['target_result_slug'] => (int) ($validated['weight_score'] ?? 1),
            ];
        }

        $question->options()->create([
            'label' => $validated['label'],
            'value' => $validated['value'],
            'next_question_id' => $validated['next_question_id'] ?? null,
            'weight' => $weight,
        ]);

        return back()->with('success', 'Pilihan jawaban ditambahkan.');
    }

    public function destroyOption(int $id, int $optionId): RedirectResponse
    {
        $option = TroubleshootingOption::whereHas('question', fn ($q) => $q->where('troubleshooting_flow_id', $id))
            ->findOrFail($optionId);
        $option->delete();

        return back()->with('success', 'Pilihan jawaban dihapus.');
    }

    public function storeResult(Request $request, int $id): RedirectResponse
    {
        $flow = TroubleshootingFlow::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'severity' => ['nullable', 'in:low,medium,high'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'estimated_cost_min' => ['nullable', 'numeric', 'min:0'],
            'estimated_cost_max' => ['nullable', 'numeric', 'min:0'],
            'repairability_score' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'affected_component' => ['nullable', 'string', 'max:150'],
            'guide_ids' => ['nullable', 'array'],
            'guide_ids.*' => ['exists:repair_guides,id'],
        ]);

        $guideIds = $validated['guide_ids'] ?? [];
        unset($validated['guide_ids']);

        $validated['slug'] = SlugGenerator::unique(TroubleshootingResult::class, $validated['name']);

        $result = $flow->results()->create($validated);

        $syncData = [];
        foreach (array_values($guideIds) as $index => $guideId) {
            $syncData[$guideId] = ['priority' => $index + 1];
        }
        $result->guides()->sync($syncData);

        return back()->with('success', 'Hasil diagnosa berhasil ditambahkan.');
    }

    public function destroyResult(int $id, int $resultId): RedirectResponse
    {
        TroubleshootingResult::where('troubleshooting_flow_id', $id)->findOrFail($resultId)->delete();

        return back()->with('success', 'Hasil diagnosa dihapus.');
    }
}
