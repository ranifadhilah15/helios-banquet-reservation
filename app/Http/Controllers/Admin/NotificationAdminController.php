<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationAdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected AdminNotificationService $notificationService
    ) {}

    /**
     * Poll latest notifications for real-time alerts.
     */
    public function poll(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $notifications = $this->notificationService->getNotifications($userId);
        $actionCount = $this->notificationService->getActionRequiredCount($userId);
        $unreadCount = $this->notificationService->getUnreadCount($userId);
        $readIds = $this->notificationService->getReadNotificationIds($userId);

        return response()->json([
            'status' => 'success',
            'action_count' => $actionCount,
            'unread_count' => $unreadCount,
            'total_count' => $unreadCount,
            'all_count' => $notifications->count(),
            'read_ids' => $readIds,
            'notifications' => $notifications->values(),
        ]);
    }

    /**
     * Mark specific notification(s) as read.
     */
    public function markRead(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $id = $request->input('id');
        $ids = $request->input('ids');

        if (! empty($id)) {
            $readIds = $this->notificationService->markAsRead($id, $userId);
        } elseif (is_array($ids) && ! empty($ids)) {
            $readIds = $this->notificationService->markAsRead($ids, $userId);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'ID notifikasi wajib disertakan.',
            ], 422);
        }

        $actionCount = $this->notificationService->getActionRequiredCount($userId);
        $unreadCount = $this->notificationService->getUnreadCount($userId);

        return response()->json([
            'status' => 'success',
            'read_ids' => $readIds,
            'action_count' => $actionCount,
            'unread_count' => $unreadCount,
            'total_count' => $unreadCount,
        ]);
    }

    /**
     * Mark all active notifications as read.
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $readIds = $this->notificationService->markAllAsRead($userId);
        $actionCount = $this->notificationService->getActionRequiredCount($userId);

        return response()->json([
            'status' => 'success',
            'read_ids' => $readIds,
            'action_count' => $actionCount,
            'unread_count' => 0,
            'total_count' => 0,
        ]);
    }
}
