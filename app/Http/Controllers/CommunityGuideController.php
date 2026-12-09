<?php

namespace App\Http\Controllers;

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

class CommunityGuideController extends Controller
{
    public function create(Request $request): View
    {
        $devices = Device::where('is_active', true)
            ->with(['category', 'brand'])
            ->orderBy('name')
            ->get();

        $problems = Problem::where('is_active', true)->orderBy('name')->get();
        $selectedDeviceId = $request->integer('device') ?: null;

        return view('community.guides.create', compact('devices', 'problems', 'selectedDeviceId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => ['required', 'exists:devices,id'],
            'problem_id' => ['nullable', 'exists:problems,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'difficulty' => ['required', 'in:easy,moderate,advanced'],
            'estimated_minutes' => ['nullable', 'integer', 'min:5', 'max:1440'],
            'risk_level' => ['required', 'in:low,medium,high'],
            'prerequisites' => ['nullable', 'string'],
            'warnings' => ['nullable', 'string'],
        ]);

        $validated['slug'] = SlugGenerator::unique(RepairGuide::class, $validated['title']);
        $validated['user_id'] = Auth::id();
        $validated['is_community'] = true;
        $validated['status'] = Auth::user()->role === 'admin' ? 'published' : 'pending';

        $guide = RepairGuide::create($validated);

        if ($guide->status === 'pending') {
            UserNotificationService::notifyUser(
                Auth::user(),
                'Draf Panduan Menunggu Moderasi',
                'Panduan "'.$guide->title.'" berhasil dikirim dengan status Pending. Lengkapi langkah perbaikan agar siap ditinjau Admin.',
                'info',
                'guide',
                route('community.guides.edit', $guide->id, absolute: false),
                'Kelola Langkah'
            );

            UserNotificationService::notifyAdmins(
                'Kiriman Panduan Komunitas Baru',
                (Auth::user()->name ?? 'Kontributor').' mengirim panduan "'.$guide->title.'" dan menunggu tinjauan moderasi.',
                'warning',
                'moderation',
                route('admin.guides.edit', $guide->id, absolute: false),
                'Tinjau Panduan',
                Auth::id()
            );
        }

        return redirect()
            ->route('community.guides.edit', $guide->id)
            ->with('success', 'Panduan berhasil dibuat dengan status Menunggu Persetujuan Admin. Lengkapi langkah perbaikan, perkakas, dan suku cadang di bawah ini.');
    }

    public function edit(RepairGuide $guide): View
    {
        $this->authorizeOwnerOrAdmin($guide);

        $guide->load(['steps', 'tools', 'parts', 'device.category', 'device.brand']);
        $devices = Device::where('is_active', true)->with(['category', 'brand'])->orderBy('name')->get();
        $problems = Problem::where('is_active', true)->orderBy('name')->get();
        $tools = Tool::where('is_active', true)->orderBy('name')->get();
        $parts = Part::where('is_active', true)->orderBy('name')->get();

        return view('community.guides.edit', compact('guide', 'devices', 'problems', 'tools', 'parts'));
    }

    public function update(Request $request, RepairGuide $guide): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($guide);

        $validated = $request->validate([
            'device_id' => ['required', 'exists:devices,id'],
            'problem_id' => ['nullable', 'exists:problems,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'difficulty' => ['required', 'in:easy,moderate,advanced'],
            'estimated_minutes' => ['nullable', 'integer', 'min:5', 'max:1440'],
            'risk_level' => ['required', 'in:low,medium,high'],
            'prerequisites' => ['nullable', 'string'],
            'warnings' => ['nullable', 'string'],
        ]);

        if (Auth::user()->role !== 'admin') {
            $validated['status'] = 'pending';
            $validated['moderation_notes'] = null;
        }

        $guide->update($validated);

        return redirect()
            ->route('community.guides.edit', $guide->id)
            ->with('success', Auth::user()->role === 'admin'
                ? 'Panduan diperbarui.'
                : 'Perubahan panduan disimpan dan dikirim ulang untuk persetujuan Admin.');
    }

    public function storeStep(Request $request, RepairGuide $guide): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($guide);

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

        if (Auth::user()->role !== 'admin' && $guide->status === 'published') {
            $guide->update(['status' => 'pending']);
        }

        return back()->with('success', 'Langkah perbaikan berhasil ditambahkan.');
    }

    public function destroyStep(RepairGuide $guide, GuideStep $step): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($guide);

        abort_unless($step->repair_guide_id === $guide->id, 404);

        MediaStorage::delete($step->image);
        $step->delete();

        return back()->with('success', 'Langkah perbaikan berhasil dihapus.');
    }

    public function syncTools(Request $request, RepairGuide $guide): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($guide);

        $validated = $request->validate([
            'tool_ids' => ['nullable', 'array'],
            'tool_ids.*' => ['exists:tools,id'],
        ]);

        $syncData = [];
        foreach ($validated['tool_ids'] ?? [] as $toolId) {
            $syncData[$toolId] = ['quantity' => 1, 'required' => true];
        }
        $guide->tools()->sync($syncData);

        return back()->with('success', 'Daftar perkakas panduan berhasil disimpan.');
    }

    public function syncParts(Request $request, RepairGuide $guide): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($guide);

        $validated = $request->validate([
            'part_ids' => ['nullable', 'array'],
            'part_ids.*' => ['exists:parts,id'],
        ]);

        $syncData = [];
        foreach ($validated['part_ids'] ?? [] as $partId) {
            $syncData[$partId] = ['quantity' => 1, 'required' => true];
        }
        $guide->parts()->sync($syncData);

        return back()->with('success', 'Daftar suku cadang panduan berhasil disimpan.');
    }

    private function authorizeOwnerOrAdmin(RepairGuide $guide): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        if ($user->role === 'admin') {
            return;
        }

        if ($guide->user_id !== $user->id) {
            abort(403, 'Kamu hanya dapat mengedit panduan yang kamu buat sendiri.');
        }
    }
}
