<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Storage;

class ReactPropertyController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            $user?->role === 'owner',
            403,
            'غير مصرح لك بمشاهدة هذه العقارات.'
        );

        $properties = Property::query()
            ->with('images')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return Inertia::render(
            'Owner/Properties/Index',
            [
                'properties' => $properties,
            ]
        );
    }

    public function edit(
        Request $request,
        Property $property
    ): Response {
        $user = $request->user();

        abort_unless(
            $user?->role === 'owner' &&
            (int) $property->user_id === (int) $user->id,
            403,
            'لا يمكنك تعديل هذا العقار.'
        );

        $property->load('images');

        return Inertia::render(
            'Owner/Properties/Edit',
            [
                'property' => $property,
            ]
        );
    }

    public function update(
        Request $request,
        Property $property
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user?->role === 'owner' &&
            (int) $property->user_id === (int) $user->id,
            403,
            'لا يمكنك تعديل هذا العقار.'
        );

        $validated = $request->validate([
            'type' => [
                'required',
                'string',
                'max:100',
            ],

            'purpose' => [
                'required',
                'in:sale,rent',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'address' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'numeric',
                'min:1',
            ],

            'rent_period' => [
                'nullable',
                'required_if:purpose,rent',
                'in:monthly,yearly',
            ],

            'area' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'rooms' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'bathrooms' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'floors' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        /*
         * عقار البيع لا يحتاج دورية إيجار
         */
        if ($validated['purpose'] === 'sale') {
            $validated['rent_period'] = null;
        }

        /*
         * العملة موحدة بالمشروع
         */
        $validated['currency'] = 'SYP';

        /*
         * لا نرسل images إلى جدول properties
         */
        $propertyData = collect($validated)
            ->except('images')
            ->all();

        $property->update($propertyData);

        /*
         * إضافة الصور الجديدة
         * الصور القديمة تبقى كما هي
         */
        foreach (
            $request->file('images', [])
            as $image
        ) {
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
                'owner.react.properties.index'
            )
            ->with(
                'success',
                'تم تعديل العقار وإضافة الصور بنجاح.'
            );
    }
    public function destroyImage(
    Request $request,
    Property $property,
    int $image
): RedirectResponse {
    $user = $request->user();

    abort_unless(
        $user?->role === 'owner' &&
        (int) $property->user_id === (int) $user->id,
        403,
        'لا يمكنك حذف صور هذا العقار.'
    );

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
        $property->update([
            'main_image_path' => null,
        ]);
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
    $user = $request->user();

    abort_unless(
        $user?->role === 'owner' &&
        (int) $property->user_id === (int) $user->id,
        403,
        'لا يمكنك حذف هذا العقار.'
    );

    $hasContracts = \App\Models\Contract::query()
        ->where('property_id', $property->id)
        ->exists();

    if ($hasContracts) {
        return back()->with(
            'error',
            'لا يمكن حذف العقار لأنه مرتبط بعقد.'
        );
    }

    $property->load('images');

    foreach ($property->images as $image) {
        Storage::disk('public')->delete(
            $image->image_path
        );
    }

    $property->images()->delete();

    $property->delete();

    return redirect()
        ->route('owner.react.properties.index')
        ->with(
            'success',
            'تم حذف العقار بنجاح.'
        );
}
}