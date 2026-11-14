<?php

namespace App\Http\Controllers\Inertia;
use App\Models\Favorite;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Property;
use Inertia\Inertia;
use Inertia\Response;

class PropertyController extends Controller
 { public function index(): Response
{
    $properties = Property::query()
        ->with('images')
        ->where('approval_status', 'approved')
        ->latest()
        ->paginate(12);

    return Inertia::render('Properties/Index', [
        'properties' => $properties,
    ]);
}

   public function show(Property $property): Response
{
    $property->load('images');

    return Inertia::render(
        'Properties/Show',
        [
            'property' => $property,
        ]
    );
}
}