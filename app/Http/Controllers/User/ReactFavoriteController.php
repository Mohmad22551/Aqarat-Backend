<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReactFavoriteController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless(
            $request->user()?->role === 'user',
            403,
            'المفضلة متاحة للمستخدم فقط.'
        );

        $propertyIds = Favorite::query()
            ->where('user_id', $request->user()->id)
            ->pluck('property_id');

        $properties = Property::query()
            ->with('images')
            ->whereIn('id', $propertyIds)
            ->where('approval_status', 'approved')
            ->latest()
            ->paginate(12);

        return Inertia::render(
            'User/Favorites/Index',
            [
                'properties' => $properties,
            ]
        );
    }

    public function store(
        Request $request,
        Property $property
    ): RedirectResponse {
        abort_unless(
            $request->user()?->role === 'user',
            403
        );

        if ($property->approval_status !== 'approved') {
            return back()->with(
                'error',
                'لا يمكن إضافة هذا العقار إلى المفضلة.'
            );
        }

        Favorite::firstOrCreate([
            'user_id' => $request->user()->id,
            'property_id' => $property->id,
        ]);

        return back()->with(
            'success',
            'تمت إضافة العقار إلى المفضلة.'
        );
    }

    public function destroy(
        Request $request,
        Property $property
    ): RedirectResponse {
        abort_unless(
            $request->user()?->role === 'user',
            403
        );

        Favorite::query()
            ->where('user_id', $request->user()->id)
            ->where('property_id', $property->id)
            ->delete();

        return back()->with(
            'success',
            'تمت إزالة العقار من المفضلة.'
        );
    }
}