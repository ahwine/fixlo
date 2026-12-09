<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Schema;

class UserNotificationService
{
    public static function notifyUser(
        int|User|null $user,
        string $title,
        string $message,
        string $level = 'info',
        string $category = 'general',
        ?string $actionUrl = null,
        ?string $actionLabel = null
    ): ?UserNotification {
        if ($user === null || ! Schema::hasTable('user_notifications')) {
            return null;
        }

        $userId = $user instanceof User ? $user->id : $user;
        if (! $userId) {
            return null;
        }

        return UserNotification::create([
            'user_id' => $userId,
            'category' => $category,
            'level' => in_array($level, ['info', 'success', 'warning', 'error'], true) ? $level : 'info',
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'action_label' => $actionLabel,
        ]);
    }

    public static function notifyAdmins(
        string $title,
        string $message,
        string $level = 'warning',
        string $category = 'moderation',
        ?string $actionUrl = null,
        ?string $actionLabel = null,
        ?int $excludeUserId = null
    ): void {
        if (! Schema::hasTable('user_notifications') || ! Schema::hasTable('users')) {
            return;
        }

        $query = User::where('role', 'admin');
        if ($excludeUserId !== null) {
            $query->where('id', '!=', $excludeUserId);
        }

        foreach ($query->pluck('id') as $adminId) {
            self::notifyUser((int) $adminId, $title, $message, $level, $category, $actionUrl, $actionLabel);
        }
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, unread_count: int}
     */
    public static function payloadForUser(?User $user): array
    {
        if (! $user || ! Schema::hasTable('user_notifications')) {
            return [
                'items' => [],
                'unread_count' => 0,
            ];
        }

        $rows = UserNotification::where('user_id', $user->id)
            ->latest('id')
            ->take(25)
            ->get();

        $unreadCount = UserNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        $items = $rows->map(fn (UserNotification $n) => [
            'id' => $n->id,
            'category' => $n->category,
            'level' => $n->level,
            'title' => $n->title,
            'message' => $n->message,
            'action_url' => $n->action_url,
            'action_label' => $n->action_label ?: 'Buka',
            'is_read' => $n->read_at !== null,
            'time_label' => $n->created_at ? $n->created_at->format('d M Y · H:i') : '-',
            'read_url' => route('notifications.read', $n->id, absolute: false),
            'delete_url' => route('notifications.destroy', $n->id, absolute: false),
        ])->values()->all();

        return [
            'items' => $items,
            'unread_count' => $unreadCount,
        ];
    }
}
