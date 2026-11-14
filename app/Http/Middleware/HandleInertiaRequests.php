<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * قالب Blade الأساسي الخاص بصفحات Inertia.
     */
    protected $rootView = 'app';

    /**
     * إصدار ملفات الواجهة.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * البيانات المشتركة بين جميع صفحات Inertia.
     *
     * @return array<string, mixed>
     */
   public function share(Request $request): array
{
    return [
        ...parent::share($request),
        'notificationMeta' => fn () => [
    'unread_count' => $request->user()
        ? $request->user()
            ->unreadNotifications()
            ->count()
        : 0,
],

        'auth' => [
            'user' => $request->user()?->only(
                'id',
                'name',
                'email',
                'role',
            ),
        ],

        'flash' => [
            'success' => fn () =>
                $request->session()->get('success'),
            'error' => fn () =>
                $request->session()->get('error'), 
        ],
    ];
}
}