<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Notifications\SystemNotification;
use App\Models\Contract;
class ReactPropertyController extends Controller
{public function index(Request $request): Response
{
    $status = $request->query('status', 'pending');
    $search = trim((string) $request->query('search', ''));

    $allowedStatuses = [
        'all',
        'pending',
        'approved',
        'rejected',
    ];

    if (! in_array($status, $allowedStatuses, true)) {
        $status = 'pending';
    }

    /*
     * نبني الاستعلام أولاً
     * بدون paginate
     */
  $query = Property::query()
    ->select('properties.*')
    ->addSelect([
        'contract_id' => Contract::query()
            ->select('id')
            ->whereColumn(
                'contracts.property_id',
                'properties.id'
            )
            ->latest('id')
            ->limit(1),

        'contract_status' => Contract::query()
            ->select('status')
            ->whereColumn(
                'contracts.property_id',
                'properties.id'
            )
            ->latest('id')
            ->limit(1),
    ])
    ->with([
        'images',
        'user:id,name,email',
    ])
    ->latest();
    /*
     * فلترة حسب حالة الموافقة
     */
    if ($status !== 'all') {
        $query->where(
            'approval_status',
            $status
        );
    }

    /*
     * البحث
     */
    if ($search !== '') {
        $query->where(function ($propertyQuery) use ($search) {

            $propertyQuery
                ->where(
                    'type',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'city',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'address',
                    'like',
                    "%{$search}%"
                )
                ->orWhereHas(
                    'user',
                    function ($userQuery) use ($search) {
                        $userQuery
                            ->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            );
                    }
                );
        });
    }

    /*
     * paginate لازم يكون بالنهاية
     * بعد تطبيق كل الفلاتر
     */
    $properties = $query
        ->paginate(12)
        ->withQueryString();

    return Inertia::render(
        'Admin/Properties/Index',
        [
            'properties' => $properties,

            'filters' => [
                'status' => $status,
                'search' => $search,
            ],

            'counts' => [
                'all' => Property::count(),

                'pending' => Property::where(
                    'approval_status',
                    'pending'
                )->count(),

                'approved' => Property::where(
                    'approval_status',
                    'approved'
                )->count(),

                'rejected' => Property::where(
                    'approval_status',
                    'rejected'
                )->count(),
            ],
        ]
    );
}
public function approve(
    
    Property $property
): RedirectResponse {
    logger()->info('PROPERTY APPROVE START', [
    'property_id' => $property->id,
    'owner_id' => $property->user_id,
]);
    logger()->info('REACT PROPERTY APPROVE HIT', [
    'property_id' => $property->id,
    'owner_id' => $property->user_id,
]);
    $property->update([
        'approval_status' => 'approved',
    ]);

    $owner = User::find($property->user_id);
    logger()->info('PROPERTY APPROVE NOTIFICATION SENT', [
    'property_id' => $property->id,
]);
    logger()->info('AFTER APPROVE NOTIFY');

    if ($owner) {
        $owner->notify(
            new SystemNotification(
                type: 'property',
                title: 'تمت الموافقة على العقار',
                message:
                    'تمت الموافقة على العقار رقم #' .
                    $property->id .
                    ' وأصبح منشوراً للمستخدمين.',
                url: '/owner/react-properties'
            )
        );
    }

    return back()->with(
        'success',
        'تمت الموافقة على العقار بنجاح.'
    );
}
  public function reject(
    Property $property
): RedirectResponse {

    $hasContracts = \App\Models\Contract::query()
        ->where(
            'property_id',
            $property->id
        )
        ->exists();

    if ($hasContracts) {
        return back()->with(
            'error',
            'لا يمكن رفض هذا العقار لأنه مرتبط بعقد.'
        );
    }

    $property->update([
        'approval_status' => 'rejected',
    ]);

    $owner = User::find(
        $property->user_id
    );

    if ($owner) {
        $owner->notify(
            new SystemNotification(
                type: 'property',
                title: 'تم رفض العقار',
                message:
                    'تم رفض العقار رقم #' .
                    $property->id .
                    ' من قبل الإدارة.',
                url: '/owner/react-properties'
            )
        );
    }

    return back()->with(
        'success',
        'تم رفض العقار.'
    );
}
    public function show(Property $property): Response
{
    $property->load([
        'images',
        'user:id,name,email',
    ]);

    return Inertia::render('Admin/Properties/Show', [
        'property' => $property,
    ]);
}
public function edit(Property $property): Response
{
    $property->load([
        'user:id,name,email',
        'images',
    ]);
    

    return Inertia::render('Admin/Properties/Edit', [
        'property' => $property,
    ]);
}

public function update(
    Request $request,
    Property $property
): RedirectResponse {
    $validated = $request->validate([
        'type' => ['required', 'string', 'max:100'],
        'purpose' => ['required', 'in:sale,rent'],
        'city' => ['required', 'string', 'max:100'],
        'address' => ['required', 'string', 'max:255'],
        'price' => ['required', 'numeric', 'min:0'],
        'currency' => ['required', 'string', 'max:10'],
        'area' => ['nullable', 'numeric', 'min:0'],
        'rooms' => ['nullable', 'integer', 'min:0'],
        'bathrooms' => ['nullable', 'integer', 'min:0'],
        'floors' => ['nullable', 'integer', 'min:0'],

        'status' => [
            'required',
            'in:متاح,مباع,مؤجر',
        ],

        'approval_status' => [
            'required',
            'in:pending,approved,rejected',
        ],

        'description' => ['nullable', 'string'],

        'images' => [
            'nullable',
            'array',
            'max:10',
        ],

        'images.*' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ]);

    $property->update(
        collect($validated)
            ->except('images')
            ->all()
    );

    foreach ($request->file('images', []) as $image) {
        $path = $image->store(
            'properties',
            'public'
        );

        $property->images()->create([
            'image_path' => $path,
        ]);
    }

    return redirect()
        ->route(
            'admin.react.properties.show',
            $property
        )
        ->with(
            'success',
            'تم تعديل العقار وإضافة الصور بنجاح.'
        );
}
public function destroyImage(
    Property $property,
    int $image
): RedirectResponse {
    $propertyImage = $property
        ->images()
        ->findOrFail($image);

    Storage::disk('public')->delete(
        $propertyImage->image_path
    );

    if (
        $property->main_image_path ===
        $propertyImage->image_path
    ) {
        $property->main_image_path = null;
        $property->save();
    }

    $propertyImage->delete();

    return back()->with(
        'success',
        'تم حذف الصورة بنجاح.'
    );
}
public function destroy(
    Request $request,
    Property $property
): RedirectResponse {
    abort_unless(
        $request->user()?->role === 'admin',
        403,
        'غير مصرح لك بحذف العقار.'
    );

    /*
    |--------------------------------------------------------------------------
    | التأكد أن العقار غير مرتبط بعقد
    |--------------------------------------------------------------------------
    */

    $hasContracts = \App\Models\Contract::query()
        ->where('property_id', $property->id)
        ->exists();

    if ($hasContracts) {
        return back()->with(
            'error',
            'لا يمكن حذف هذا العقار لأنه مرتبط بعقد.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | نحفظ بيانات المالك والعقار قبل الحذف
    |--------------------------------------------------------------------------
    */

    $owner = User::find($property->user_id);

    $propertyId = $property->id;
    $propertyType = $property->type;
    $propertyAddress = $property->address;

    /*
    |--------------------------------------------------------------------------
    | حذف الصور
    |--------------------------------------------------------------------------
    */

    $property->load('images');

    foreach ($property->images as $image) {
        Storage::disk('public')->delete(
            $image->image_path
        );
    }

    $property->images()->delete();

    /*
    |--------------------------------------------------------------------------
    | حذف العقار
    |--------------------------------------------------------------------------
    */

    $property->delete();

    /*
    |--------------------------------------------------------------------------
    | إشعار المالك
    |--------------------------------------------------------------------------
    */

    if (
        $owner &&
        $owner->role === 'owner'
    ) {
        $owner->notify(
            new SystemNotification(
                type: 'property',
                title: 'تم حذف عقارك',
                message:
                    'قامت الإدارة بحذف العقار رقم #' .
                    $propertyId .
                    ' - ' .
                    $propertyType .
                    (
                        $propertyAddress
                            ? ' - ' . $propertyAddress
                            : ''
                    ) .
                    '.',
                url: '/owner/react-properties'
            )
        );
    }

    return redirect()
        ->route(
            'admin.react.properties.index',
            [
                'status' => 'all',
            ]
        )
        ->with(
            'success',
            'تم حذف العقار بنجاح.'
        );
}
}