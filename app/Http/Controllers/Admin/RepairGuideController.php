<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\GuideStep;
use App\Models\Part;
use App\Models\Problem;
use App\Models\RepairGuide;
use App\Models\Tool;
use App\Services\UserNotificationService;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RepairGuideController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = RepairGuide::with(['device', 'problem', 'author'])->withCount(['steps', 'tools', 'parts']);

        if (in_array($statusFilter, ['pending', 'published', 'draft', 'rejected', 'archived'], true)) {
            $query->where('status', $statusFilter);
        }

        $items = $query->latest()->paginate(10)->withQueryString();
        $pendingCount = RepairGuide::where('status', 'pending')->count();

        return view('admin.guides.index', compact('items', 'statusFilter', 'pendingCount'));
    }

    public function create(): View
    {
        $devices = Device::with('category')->orderBy('name')->get();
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
            'status' => ['required', 'in:draft,pending,published,rejected,archived'],
        ]);

        $validated['slug'] = SlugGenerator::unique(RepairGuide::class, $validated['title']);
        $validated['user_id'] = Auth::id();
        $validated['is_community'] = false;

        $guide = RepairGuide::create($validated);

        return redirect()->route('admin.guides.edit', $guide->id)->with('success', 'Panduan servis dibuat. Lanjutkan dengan menambahkan langkah perbaikan, perkakas, dan suku cadang di bawah.');
    }

    public function edit(int $id): View
    {
        $item = RepairGuide::with(['steps', 'tools', 'parts', 'author'])->findOrFail($id);
        $devices = Device::with('category')->orderBy('name')->get();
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
            'moderation_notes' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,pending,published,rejected,archived'],
        ]);

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $validated['slug'] = SlugGenerator::unique(RepairGuide::class, $slugSource, $item->id);

        $item->update($validated);

        return redirect()->route('admin.guides.edit', $item->id)->with('success', 'Panduan servis berhasil diperbarui.');
    }

    public function approve(int $id): RedirectResponse
    {
        $guide = RepairGuide::findOrFail($id);
        $guide->update([
            'status' => 'published',
            'moderation_notes' => null,
        ]);

        if ($guide->user_id && (int) $guide->user_id !== (int) Auth::id()) {
            UserNotificationService::notifyUser(
                (int) $guide->user_id,
                'Panduan Disetujui & Terbit',
                'Panduan "'.$guide->title.'" telah diverifikasi Admin dan sekarang tayang di katalog publik Fixlo.',
                'success',
                'moderation',
                route('repair-guides.show', $guide->slug, absolute: false),
                'Lihat Panduan'
            );
        }

        return back()->with('success', 'Panduan "'.$guide->title.'" disetujui dan sekarang tayang di publik.');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $guide = RepairGuide::findOrFail($id);
        $validated = $request->validate([
            'moderation_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $notes = $validated['moderation_notes'] ?? 'Perlu dilengkapi langkah atau catatan keselamatan sebelum diterbitkan.';

        $guide->update([
            'status' => 'rejected',
            'moderation_notes' => $notes,
        ]);

        if ($guide->user_id && (int) $guide->user_id !== (int) Auth::id()) {
            UserNotificationService::notifyUser(
                (int) $guide->user_id,
                'Panduan Perlu Revisi',
                'Catatan moderator untuk "'.$guide->title.'": '.$notes,
                'warning',
                'moderation',
                route('community.guides.edit', $guide->id, absolute: false),
                'Perbaiki Panduan'
            );
        }

        return back()->with('success', 'Panduan "'.$guide->title.'" dikembalikan untuk revisi.');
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
