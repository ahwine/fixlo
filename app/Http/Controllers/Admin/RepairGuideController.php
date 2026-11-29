<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\GuideStep;
use App\Models\Part;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\Tool;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepairGuideController extends Controller
{
    public function index(): View
    {
        $items = RepairGuide::with(['device', 'problem'])->withCount('steps')->latest()->paginate(10);

        return view('admin.guides.index', compact('items'));
    }

    public function create(): View
    {
        $devices = Device::orderBy('name')->get();
        $problems = Problem::orderBy('name')->get();

        return view('admin.guides.create', compact('devices', 'problems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => ['nullable', 'exists:devices,id'],
            'problem_id' => ['nullable', 'exists:problems,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'difficulty' => ['required', 'in:easy,moderate,advanced'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'risk_level' => ['required', 'in:low,medium,high'],
            'prerequisites' => ['nullable', 'string'],
            'warnings' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
        ]);

        $validated['slug'] = SlugGenerator::unique(RepairGuide::class, $validated['title']);

        $guide = RepairGuide::create($validated);

        return redirect()->route('admin.guides.edit', $guide->id)->with('success', 'Panduan servis dibuat. Lanjutkan dengan menambahkan langkah perbaikan, perkakas, dan suku cadang di bawah.');
    }

    public function edit(int $id): View
    {
        $item = RepairGuide::with(['steps', 'tools', 'parts'])->findOrFail($id);
        $devices = Device::orderBy('name')->get();
        $problems = Problem::orderBy('name')->get();
        $tools = Tool::orderBy('name')->get();
        $parts = Part::orderBy('name')->get();

        return view('admin.guides.edit', compact('item', 'devices', 'problems', 'tools', 'parts'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = RepairGuide::findOrFail($id);

        $validated = $request->validate([
            'device_id' => ['nullable', 'exists:devices,id'],
            'problem_id' => ['nullable', 'exists:problems,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'difficulty' => ['required', 'in:easy,moderate,advanced'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'risk_level' => ['required', 'in:low,medium,high'],
            'prerequisites' => ['nullable', 'string'],
            'warnings' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $validated['slug'] = SlugGenerator::unique(RepairGuide::class, $slugSource, $item->id);

        $item->update($validated);

        return redirect()->route('admin.guides.edit', $item->id)->with('success', 'Panduan servis berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $guide = RepairGuide::with('steps')->findOrFail($id);
        foreach ($guide->steps as $step) {
            MediaStorage::delete($step->image);
        }
        $guide->delete();

        return back()->with('success', 'Panduan servis berhasil dihapus.');
    }

    public function storeStep(Request $request, int $id): RedirectResponse
    {
        $guide = RepairGuide::findOrFail($id);

        $validated = $request->validate([
            'step_number' => ['required', 'integer', 'min:1', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'warning' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::storeImage($request->file('image'), 'guides');
        }

        $guide->steps()->create($validated);

        return back()->with('success', 'Langkah perbaikan berhasil ditambahkan.');
    }

    public function destroyStep(int $id, int $stepId): RedirectResponse
    {
        $step = GuideStep::where('repair_guide_id', $id)->findOrFail($stepId);
        MediaStorage::delete($step->image);
        $step->delete();

        return back()->with('success', 'Langkah perbaikan berhasil dihapus.');
    }

    public function syncTools(Request $request, int $id): RedirectResponse
    {
        $guide = RepairGuide::findOrFail($id);

        $validated = $request->validate([
            'tool_ids' => ['nullable', 'array'],
            'tool_ids.*' => ['exists:tools,id'],
        ]);

        $syncData = [];
        foreach ($validated['tool_ids'] ?? [] as $toolId) {
            $syncData[$toolId] = ['quantity' => 1, 'required' => true];
        }
        $guide->tools()->sync($syncData);

        return back()->with('success', 'Daftar perkakas panduan diperbarui.');
    }

    public function syncParts(Request $request, int $id): RedirectResponse
    {
        $guide = RepairGuide::findOrFail($id);

        $validated = $request->validate([
            'part_ids' => ['nullable', 'array'],
            'part_ids.*' => ['exists:parts,id'],
        ]);

        $syncData = [];
        foreach ($validated['part_ids'] ?? [] as $partId) {
            $syncData[$partId] = ['quantity' => 1, 'required' => true];
        }
        $guide->parts()->sync($syncData);

        return back()->with('success', 'Daftar suku cadang panduan diperbarui.');
    }
}
