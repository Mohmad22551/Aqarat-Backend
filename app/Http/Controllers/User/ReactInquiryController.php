<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\User;
use App\Notifications\SystemNotification;

class ReactInquiryController extends Controller
{
    /**
     * عرض طلبات المستخدم الحالي.
     */
    public function index(Request $request): Response
    {
        $inquiries = PropertyInquiry::query()
            ->with('property.images')
            ->where('sender_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return Inertia::render('User/Inquiries/Index', [
            'inquiries' => $inquiries,
        ]);
    }

    /**
     * إرسال طلب اهتمام جديد.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'property_id' => [
            'required',
            'exists:properties,id',
        ],

        'phone' => [
            'required',
            'string',
            'max:30',
        ],

        'message' => [
            'nullable',
            'string',
            'max:2000',
        ],
    ]);

    $property = Property::findOrFail(
        $validated['property_id']
    );

    if (!$property->user_id) {
        return back()->with(
            'error',
            'لا يوجد مالك مرتبط بهذا العقار.'
        );
    }

    if (
        (int) $property->user_id ===
        (int) $request->user()->id
    ) {
        abort(
            403,
            'لا يمكنك إرسال طلب على عقارك.'
        );
    }

    if ($property->status !== 'متاح') {
        return back()->with(
            'error',
            'هذا العقار غير متاح حالياً.'
        );
    }

    $existingInquiry = PropertyInquiry::query()
        ->where(
            'property_id',
            $property->id
        )
        ->where(
            'sender_id',
            $request->user()->id
        )
        ->whereIn(
            'status',
            [
                'new',
                'viewed',
                'accepted',
            ]
        )
        ->exists();

    if ($existingInquiry) {
        return back()->with(
            'error',
            'لديك طلب قائم مسبقاً على هذا العقار.'
        );
    }

    $inquiry = PropertyInquiry::create([
        'sender_id' => $request->user()->id,
        'owner_id' => $property->user_id,
        'property_id' => $property->id,
        'phone' => $validated['phone'],
        'message' => $validated['message'] ?? null,
        'status' => 'new',
    ]);

    /*
    |--------------------------------------------------------------------------
    | إرسال إشعار إلى مالك العقار
    |--------------------------------------------------------------------------
    */

    $owner = User::find(
        $property->user_id
    );

    if ($owner) {
        $purposeText =
            $property->purpose === 'rent'
                ? 'الإيجار'
                : 'الشراء';

        $owner->notify(
            new SystemNotification(
                type: 'inquiry',
                title: 'طلب اهتمام جديد',
                message:
                    $request->user()->name .
                    ' أرسل طلب ' .
                    $purposeText .
                    ' جديد على العقار رقم #' .
                    $property->id .
                    '.',
                url: '/react-inquiries'
            )
        );
    }

    return redirect()
        ->route(
            'user.react.inquiries.index'
        )
        ->with(
            'success',
            'تم إرسال طلب الاهتمام بنجاح.'
        );
}

    /**
     * عرض تفاصيل طلب واحد.
     */
    public function show(
        Request $request,
        $inquiry
    ): Response {
      $record = PropertyInquiry::query()
    ->with([
        'sender',
        'property.images',
    ])
    ->where('sender_id', $request->user()->id)
    ->findOrFail($inquiry);
        return Inertia::render('User/Inquiries/Show', [
            'inquiry' => [
                'id' => $record->id,
                'phone' => $record->phone,
                'message' => $record->message,
                'status' => $record->status,
                'created_at' => $record->created_at,
                'updated_at' => $record->updated_at,

                'user' => $record->sender
                    ? [
                        'id' => $record->sender->id,
                        'name' => $record->sender->name,
                        'email' => $record->sender->email,
                    ]
                    : null,

                'property' => $record->property
                    ? [
                        'id' => $record->property->id,
                        'type' => $record->property->type,
                        'city' => $record->property->city,
                        'address' => $record->property->address,
                        'purpose' => $record->property->purpose,
                        'price' => $record->property->price,
                        'currency' => $record->property->currency,
                         'main_image_path' =>
            $record->property->main_image_path,

        'images' =>
            $record->property->images,
                    ]
                    : null,
            ],
        ]);
    }
    public function destroy(Request $request, $inquiry)
{
    $record = PropertyInquiry::query()
        ->where('sender_id', $request->user()->id)
        ->whereKey($inquiry)
        ->firstOrFail();

    if (in_array($record->status, ['accepted', 'converted'], true)) {
        return back()->with(
            'error',
            'لا يمكن حذف الطلب بعد قبوله أو تحويله إلى عقد.'
        );
    }

    $record->delete();

    return redirect()
        ->route('user.react.inquiries.index')
        ->with('success', 'تم حذف طلب الاهتمام بنجاح.');
}
}