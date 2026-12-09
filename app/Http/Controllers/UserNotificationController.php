<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserNotificationController extends Controller
{
    public function markRead(Request $request, UserNotification $notification): JsonResponse|RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) Auth::id(), 403);

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        if ($notification->action_url && str_starts_with($notification->action_url, '/')) {
            return redirect()->to($notification->action_url);
        }

        return back();
    }

    public function readAll(Request $request): JsonResponse|RedirectResponse
    {
        UserNotification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Seluruh notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Request $request, UserNotification $notification): JsonResponse|RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) Auth::id(), 403);

        $notification->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Notifikasi dihapus.');
    }

    public function clearAll(Request $request): JsonResponse|RedirectResponse
    {
        UserNotification::where('user_id', Auth::id())->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Seluruh riwayat notifikasi telah dibersihkan.');
    }
}
