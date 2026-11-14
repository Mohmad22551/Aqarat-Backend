<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\User;
use App\Notifications\SystemNotification;
class PropertyInquiryController extends Controller
{
    /**
     * عرض الطلبات بواجهة Blade.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless(
            in_array($user->role, ['admin', 'owner'], true),
            403,
            'غير مصرح لك بمشاهدة الطلبات.'
        );

        $query = PropertyInquiry::with([
            'property',
            'sender',
            'owner',
        ])->latest();

        // المالك يشاهد فقط الطلبات الخاصة بعقاراته
        if ($user->role === 'owner') {
            $query->where('owner_id', $user->id);
        }

        // الأدمن يشاهد فقط الطلبات التي وافق عليها المالك
        if ($user->role === 'admin') {
            $query->where('status', 'accepted');
        }

        $inquiries = $query->paginate(10);

        return view(
            'inquiries.index',
            compact('inquiries')
        );
    }

    /**
     * عرض الطلبات بواجهة React/Inertia.
     */
    public function reactIndex(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            in_array($user->role, ['admin', 'owner'], true),
            403,
            'غير مصرح لك بمشاهدة الطلبات.'
        );

        $query = PropertyInquiry::query()
            ->with([
                'property:id,user_id,type,city,address,price,currency,purpose,status',
                'sender:id,name,email',
                'owner:id,name,email',
            ])
            ->latest();

        // المالك يشاهد طلبات عقاراته فقط
        if ($user->role === 'owner') {
            $query->where('owner_id', $user->id);
        }

        // الأدمن يشاهد فقط الطلبات الجاهزة لإنشاء عقد
        if ($user->role === 'admin') {
            $query->where('status', 'accepted');
        }

        return Inertia::render('Inquiries/Index', [
            'inquiries' => $query->paginate(10),

            // رح نستخدمها بالواجهة لتغيير الأزرار
            'viewerRole' => $user->role,
        ]);
    }

    /**
     * إرسال طلب اهتمام بالعقار.
     */
    public function store(
        Request $request,
        Property $property
    ) {
        $user = $request->user();

        abort_if(
            $user->id === $property->user_id,
            403,
            'لا يمكنك إرسال طلب على عقارك.'
        );

        abort_if(
            ! $property->user_id,
            422,
            'لا يوجد مالك مرتبط بهذا العقار.'
        );

        if ($property->status !== 'متاح') {
            return back()->with(
                'error',
                'هذا العقار غير متاح حالياً.'
            );
        }

        $validated = $request->validate([
            'phone' => [
                'required',
                'string',
                'max:30',
            ],
            'message' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.max' => 'رقم الهاتف طويل جداً.',
            'message.max' =>
                'الرسالة يجب ألا تتجاوز 1000 حرف.',
        ]);

        $existingInquiry = PropertyInquiry::query()
            ->where('property_id', $property->id)
            ->where('sender_id', $user->id)
            ->whereIn(
                'status',
                ['new', 'viewed', 'accepted']
            )
            ->exists();

        if ($existingInquiry) {
            return back()->with(
                'error',
                'لديك طلب قائم مسبقاً على هذا العقار.'
            );
        }

        PropertyInquiry::create([
            'property_id' => $property->id,
            'sender_id' => $user->id,
            'owner_id' => $property->user_id,
            'phone' => $validated['phone'],
            'message' => $validated['message'] ?? null,
            'status' => 'new',
        ]);
        $owner = User::find($property->user_id);

$owner?->notify(
    new SystemNotification(
        type: 'inquiry',
        title: 'طلب اهتمام جديد',
        message:
            $request->user()->name .
            ' أرسل طلب اهتمام على العقار #' .
            $property->id,
        url: '/react-inquiries'
    )
);

        return back()->with(
            'success',
            'تم إرسال طلبك إلى مالك العقار بنجاح.'
        );
    }

    /**
     * قبول الطلب - المالك فقط.
     */
    public function accept(
        Request $request,
        PropertyInquiry $inquiry
    ) {
        $user = $request->user();

        abort_unless(
            $user->role === 'owner' &&
            (int) $inquiry->owner_id === (int) $user->id,
            403,
            'غير مصرح لك بقبول هذا الطلب.'
        );

        if (! in_array(
            $inquiry->status,
            ['new', 'viewed'],
            true
        )) {
            return back()->with(
                'error',
                'لا يمكن قبول هذا الطلب بحالته الحالية.'
            );
        }

        $inquiry->update([
            'status' => 'accepted',
            
        ]);
        $customer = User::find($inquiry->sender_id);

$customer?->notify(
    new SystemNotification(
        type: 'inquiry_status',
        title: 'تم قبول طلب الاهتمام',
        message:
            'تم قبول طلب اهتمامك بالعقار #' .
            $inquiry->property_id .
            ' وسيتم متابعة إجراءات العقد.',
        url:
            '/user/react-inquiries/' .
            $inquiry->id
    )
);

        return back()->with(
            'success',
            'تم قبول الطلب وإرساله إلى الأدمن لإنشاء العقد.'
        );
    }

    /**
     * رفض الطلب - المالك فقط.
     */
    public function reject(
        Request $request,
        PropertyInquiry $inquiry
    ) {
        $user = $request->user();

        abort_unless(
            $user->role === 'owner' &&
            (int) $inquiry->owner_id === (int) $user->id,
            403,
            'غير مصرح لك برفض هذا الطلب.'
        );

        if (! in_array(
            $inquiry->status,
            ['new', 'viewed', 'accepted'],
            true
        )) {
            return back()->with(
                'error',
                'لا يمكن رفض هذا الطلب بحالته الحالية.'
            );
        }

        $inquiry->update([
            'status' => 'rejected',
        ]);
        $customer = User::find($inquiry->sender_id);

$customer?->notify(
    new SystemNotification(
        type: 'inquiry_status',
        title: 'تم رفض طلب الاهتمام',
        message:
            'تم رفض طلب اهتمامك بالعقار #' .
            $inquiry->property_id,
        url:
            '/user/react-inquiries/' .
            $inquiry->id
    )
);

        return back()->with(
            'success',
            'تم رفض الطلب.'
        );
    }

    /**
     * طلبات المستخدم.
     */
    public function userReactIndex(
        Request $request
    ): Response {
        $user = $request->user();

        abort_unless(
            $user?->role === 'user',
            403,
            'غير مصرح لك بمشاهدة هذه الطلبات.'
        );

        $inquiries = PropertyInquiry::query()
            ->with([
                'property:id,type,city,address,purpose,status',
            ])
            ->where('sender_id', $user->id)
            ->latest()
            ->paginate(10);

        return Inertia::render(
            'User/Inquiries/Index',
            [
                'inquiries' => $inquiries,
            ]
        );
    }
}