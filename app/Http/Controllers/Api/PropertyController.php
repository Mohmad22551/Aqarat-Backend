<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum')->except(['index', 'show', 'search']);
    // }

public function index(Request $request)
    {
        $user = auth('sanctum')->user();

        if ($user && $user->hasRole('owner')) {
            $properties = Property::with('images')
                ->where('user_id', $user->id)
                ->latest()->paginate(20);
        } else {
            $properties = Property::with('images')->latest()->paginate(20);
        }

        return response()->json($properties);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'status' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:0',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'floors' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = auth('sanctum')->id();
        $property = Property::create($validated);

        if ($request->hasFile('images')) {
            $sortOrder = 1;
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('properties', $filename, 'public');

                $property->images()->create([
                    'image_path' => 'properties/' . $filename,
                    'is_main' => $index === 0 ? 1 : 0,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        return response()->json($property->load('images'), 201);
    }

    public function show($id)
    {
        $property = Property::with('images')->findOrFail($id);

        foreach ($property->images as $image) {
            $image->full_url = asset('storage/' . $image->image_path);
        }

        return response()->json($property);
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $user = auth('sanctum')->user();

        if ($property->user_id !== $user->id && !$user->hasRole('admin')) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        $validated = $request->validate([
            'type' => 'sometimes|string',
            'status' => 'sometimes|string',
            'address' => 'sometimes|string|max:255',
            'city' => 'sometimes|string|max:100',
            'price' => 'sometimes|numeric|min:0',
            'area' => 'sometimes|numeric|min:0',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'floors' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $property->update($validated);

        return response()->json($property->load('images'));
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $user = auth('sanctum')->user();

        if ($property->user_id !== $user->id && !$user->hasRole('admin')) {
            return response()->json(['message' => 'غير مصرح لك'], 403);
        }

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return response()->json(null, 204);
    }

    public function search(Request $request)
    {
        $query = Property::with('images');

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return response()->json($query->latest()->paginate(12));
    }
}