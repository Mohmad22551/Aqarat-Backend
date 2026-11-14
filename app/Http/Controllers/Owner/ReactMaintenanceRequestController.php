<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReactMaintenanceRequestController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless(
            $request->user()?->role === 'owner',
            403
        );

        $requests = MaintenanceRequest::query()
            ->with([
                'user:id,name,email',
                'property:id,user_id,type,city,address',
            ])
            ->whereHas(
                'property',
                function ($query) use ($request) {
                    $query->where(
                        'user_id',
                        $request->user()->id
                    );
                }
            )
            ->latest()
            ->paginate(10);

        return Inertia::render(
            'Owner/MaintenanceRequests/Index',
            [
                'requests' => $requests,
            ]
        );
    }

    public function show(
        Request $request,
        MaintenanceRequest $maintenance
    ): Response {
        abort_unless(
            $request->user()?->role === 'owner',
            403
        );

        $maintenance->load([
            'user:id,name,email',
            'property:id,user_id,type,city,address',
        ]);

        abort_unless(
            (int) $maintenance->property?->user_id ===
            (int) $request->user()->id,
            403,
            'هذا الطلب لا يخص أحد عقاراتك.'
        );

        return Inertia::render(
            'Owner/MaintenanceRequests/Show',
            [
                'maintenance' => $maintenance,
            ]
        );
    }

    public function updateStatus(
        Request $request,
        MaintenanceRequest $maintenance
    ) {
        abort_unless(
            $request->user()?->role === 'owner',
            403
        );

        $maintenance->loadMissing([
            'property:id,user_id',
            'user:id,name,email',
        ]);

        abort_unless(
            (int) $maintenance->property?->user_id ===
            (int) $request->user()->id,
            403,
            'هذا الطلب لا يخص أحد عقاراتك.'
        );

        $validated = $request->validate([
            'status' => [
                'required',
                'in:in_progress,completed,rejected',
            ],
        ]);

        $currentStatus =
            $maintenance->status ?: 'new';

        $allowedTransitions = [
            'new' => [
                'in_progress',
                'rejected',
            ],

            'in_progress' => [
                'completed',
                'rejected',
            ],

            'completed' => [],

            'rejected' => [],
        ];

        if (
            !in_array(
                $validated['status'],
                $allowedTransitions[$currentStatus] ?? [],
                true
            )
        ) {
            return back()->with(
                'error',
                'لا يمكن تغيير حالة هذا الطلب بهذه الطريقة.'
            );
        }

        $maintenance->update([
            'status' => $validated['status'],
        ]);

        $statusText = match ($validated['status']) {
            'in_progress' => 'قيد المعالجة',
            'completed' => 'مكتمل',
            'rejected' => 'مرفوض',
            default => 'تم التحديث',
        };

        $message = match ($validated['status']) {
            'in_progress' =>
                'تم بدء معالجة طلب الصيانة.',

            'completed' =>
                'تم تسجيل طلب الصيانة كمكتمل.',

            'rejected' =>
                'تم رفض طلب الصيانة.',

            default =>
                'تم تحديث حالة الطلب.',
        };

        /*
        |--------------------------------------------------------------------------
        | إرسال إشعار للمستخدم صاحب طلب الصيانة
        |--------------------------------------------------------------------------
        */

        $maintenance->user?->notify(
            new SystemNotification(
                type: 'maintenance',
                title: 'تحديث طلب الصيانة',
                message:
                    'تم تغيير حالة طلب الصيانة رقم #' .
                    $maintenance->id .
                    ' إلى: ' .
                    $statusText .
                    '.',
                url:
                    '/user/react-maintenance/' .
                    $maintenance->id
            )
        );

        return back()->with(
            'success',
            $message
        );
    }
}