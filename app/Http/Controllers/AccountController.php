<?php

namespace App\Http\Controllers;

use App\Models\RepairGuide;
use App\Models\RepairHistory;
use App\Services\UserNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();

        $savedGuides = $user->savedGuides()
            ->with(['device.brand', 'problem'])
            ->get();

        $authoredGuides = $user->authoredGuides()
            ->with(['device.brand', 'device.category'])
            ->withCount('steps')
            ->get();

        $repairHistories = $user->repairHistories()
            ->with(['device', 'problem', 'repairGuide', 'troubleshootingResult.flow'])
            ->take(10)
            ->get();

        return view('dashboard', compact('savedGuides', 'authoredGuides', 'repairHistories'));
    }

    public function toggleSavedGuide(RepairGuide $guide): RedirectResponse
    {
        $user = Auth::user();

        $alreadySaved = $user->savedGuides()->where('repair_guide_id', $guide->id)->exists();

        if ($alreadySaved) {
            $user->savedGuides()->detach($guide->id);

            return back()->with('success', 'Panduan dihapus dari daftar favorit.');
        }

        $user->savedGuides()->attach($guide->id, ['created_at' => now()]);

        return back()->with('success', 'Panduan berhasil disimpan ke akun kamu.');
    }

    public function storeGuideHistory(Request $request, RepairGuide $guide): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:started,completed'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        RepairHistory::create([
            'user_id' => Auth::id(),
            'device_id' => $guide->device_id,
            'problem_id' => $guide->problem_id,
            'repair_guide_id' => $guide->id,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        if ($validated['status'] === 'completed') {
            UserNotificationService::notifyUser(
                Auth::user(),
                'Prosedur Servis Selesai Dicatat',
                'Penyelesaian panduan "'.$guide->title.'" telah tercatat pada riwayat servis akunmu.',
                'success',
                'guide',
                route('dashboard', absolute: false),
                'Lihat Riwayat'
            );
        }

        return back()->with('success', 'Status pengerjaan panduan dicatat di riwayat servis kamu.');
    }
}
