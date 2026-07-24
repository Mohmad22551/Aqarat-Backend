<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // إذا كان المستخدم مديراً، يرى إحصائيات كل النظام
        if ($user && $user->hasRole('admin')) {
            $totalProperties = Property::count();
            $latestProperties = Property::with('images')->latest()->take(5)->get();
        } 
        // إذا كان مالكاً، يرى إحصائيات عقاراته فقط
        elseif ($user && $user->hasRole('owner')) {
            $totalProperties = Property::where('user_id', $user->id)->count();
            $latestProperties = Property::with('images')->where('user_id', $user->id)->latest()->take(5)->get();
        } 
        // للمستخدم العادي أو الزائر
        else {
            $totalProperties = 0;
            $latestProperties = collect(); // مجموعة فارغة
        }

        $availableProperties = $totalProperties; // مؤقتاً
        $soldProperties = 0; // مؤقتاً

        // نعيد صفحة الداشبورد وليس صفحة index العقارات
        return view('dashboard', compact(
            'totalProperties', 
            'availableProperties', 
            'soldProperties', 
            'latestProperties'
        ));
    }
}