<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
  public function index()
{
    $user = auth()->user();

    $query = Property::query();

    if ($user->role === 'owner') {
        $query->where('user_id', $user->id);
    }

    $totalProperties = (clone $query)->count();

    $availableProperties = (clone $query)
        ->where('status', 'متاح')
        ->count();

    $soldProperties = (clone $query)
        ->where('status', 'مباع')
        ->count();

    $latestProperties = (clone $query)
        ->with('images')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalProperties',
        'availableProperties',
        'soldProperties',
        'latestProperties'
    ));
}
}