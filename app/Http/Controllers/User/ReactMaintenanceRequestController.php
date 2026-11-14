<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\User;
use App\Notifications\SystemNotification;

class ReactMaintenanceRequestController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless(
            $request->user()?->role === 'user',
            403
        );

        $requests = MaintenanceRequest::query()
            ->with([
                'property:id,type,city,address,purpose',
            ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return Inertia::render(
            'User/MaintenanceRequests/Index',
            [
                'requests' => $requests,
            ]
        );
    }

    public function create(Request $request): Response
    {
        abort_unless(
            $request->user()?->role === 'user',
            403
        );

        /*
         * نعرض فقط العقارات التي لدى المستخدم
         * عقد إيجار نشط عليها.
         */
        $properties = Contract::query()
            ->with([
                'property:id,type,city,address,purpose,status',
            ])
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->whereHas('property', function ($query) {
                $query->where('purpose', 'rent');
            })
            ->get()
            ->pluck('property')
            ->filter()
            ->unique('id')
            ->values();

        return Inertia::render(
            'User/MaintenanceRequests/Create',
            [
                'properties' => $properties,
            ]
        );
    }

    public function store(Request $request)
    {
        abort_unless(
            $request->user()?->role === 'user',
            403
        );

        $validated = $request->validate([
            'property_id' => [
                'required',
                'exists:properties,id',
            ],

            'problem' => [
                'required',
                'string',
                'max:3000',
            ],

            'maintenance_location' => [
                'required',
                'string',
                'max:255',
            ],

            'priority' => [
                'required',
                'in:normal,urgent',
            ],
        ], [
            'property_id.required' =>
                'يرجى اختيار العقار.',

            'problem.required' =>
                'يرجى كتابة مشكلة الصيانة.',

            'maintenance_location.required' =>
                'يرجى تحديد مكان الصيانة.',

            'priority.required' =>
                'يرجى تحديد أولوية الطلب.',
        ]);

        /*
         * حماية:
         * لا يستطيع المستخدم إرسال صيانة
         * لعقار ليس لديه عقد إيجار نشط عليه.
         */
        $hasActiveRentalContract = Contract::query()
            ->where('user_id', $request->user()->id)
            ->where('property_id', $validated['property_id'])
            ->where('status', 'active')
            ->whereHas('property', function ($query) {
                $query->where('purpose', 'rent');
            })
            ->exists();

        abort_unless(
            $hasActiveRentalContract,
            403,
            'لا يمكنك إرسال طلب صيانة لهذا العقار.'
        );

      $maintenance = MaintenanceRequest::create([
    'user_id' => $request->user()->id,
    'property_id' => $validated['property_id'],
    'problem' => $validated['problem'],
    'maintenance_location' =>
        $validated['maintenance_location'],
    'priority' => $validated['priority'],
    'status' => 'new',
]);

$maintenance->load(
    'property:id,user_id,type,city,address'
);

$owner = User::find(
    $maintenance->property?->user_id
);

$priorityText =
    $maintenance->priority === 'urgent'
        ? 'عاجل'
        : 'عادي';

$owner?->notify(
    new SystemNotification(
        type: 'maintenance',
        title: 'طلب صيانة جديد',
        message:
            $request->user()->name .
            ' أرسل طلب صيانة جديد للعقار #' .
            $maintenance->property_id .
            ' - الأولوية: ' .
            $priorityText .
            '.',
        url:
            '/owner/react-maintenance/' .
            $maintenance->id
    )
);

        return redirect()
            ->route('user.react.maintenance.index')
            ->with(
                'success',
                'تم إرسال طلب الصيانة بنجاح.'
            );
    }

    public function show(
        Request $request,
        MaintenanceRequest $maintenance
    ): Response {
        abort_unless(
            $request->user()?->role === 'user' &&
            (int) $maintenance->user_id ===
            (int) $request->user()->id,
            403
        );

        $maintenance->load([
            'property:id,type,city,address,purpose',
        ]);

        return Inertia::render(
            'User/MaintenanceRequests/Show',
            [
                'maintenance' => $maintenance,
            ]
        );
    }
}