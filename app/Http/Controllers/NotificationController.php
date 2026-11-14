<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        $notifications
            ->getCollection()
            ->transform(function ($notification) {
                return [
                    'id' => $notification->id,

                    'type' =>
                        $notification->data['type']
                        ?? 'general',

                    'title' =>
                        $notification->data['title']
                        ?? 'إشعار',

                    'message' =>
                        $notification->data['message']
                        ?? '',

                    'url' =>
                        $notification->data['url']
                        ?? '/notifications',

                    'read_at' =>
                        $notification->read_at,

                    'created_at' =>
                        $notification->created_at,
                ];
            });

        return Inertia::render(
            'Notifications/Index',
            [
                'notifications' => $notifications,

                'counts' => [
                    'total' => $request->user()
                        ->notifications()
                        ->count(),

                    'unread' => $request->user()
                        ->unreadNotifications()
                        ->count(),
                ],
            ]
        );
    }

    public function read(
        Request $request,
        string $id
    ): RedirectResponse {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        if (! $notification->read_at) {
            $notification->markAsRead();
        }

        $url =
            $notification->data['url']
            ?? '/notifications';

        /*
         * منع تحويل المستخدم إلى رابط خارجي
         */
        if (! str_starts_with($url, '/')) {
            $url = '/notifications';
        }

        return redirect($url);
    }

    public function readAll(
        Request $request
    ): RedirectResponse {
        $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'تم اعتبار جميع الإشعارات مقروءة.'
        );
    }

    public function destroy(
        Request $request,
        string $id
    ): RedirectResponse {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->delete();

        return back()->with(
            'success',
            'تم حذف الإشعار.'
        );
    }

    public function clearRead(
        Request $request
    ): RedirectResponse {
        $request->user()
            ->readNotifications()
            ->delete();

        return back()->with(
            'success',
            'تم حذف الإشعارات المقروءة.'
        );
    }
}