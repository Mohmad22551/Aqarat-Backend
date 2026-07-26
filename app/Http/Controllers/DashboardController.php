<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. معرفة المستخدم الحالي الذي سجل دخوله
        $user = Auth::user();
        
        // 2. تجهيز استعلام أساسي للعقارات
        $query = Property::query();

        // 3. تطبيق فلتر الصلاحيات (المدير، المالك، المستأجر)
        if ($user->role === 'admin') {
            // المدير: لا نضع أي فلتر، الاستعلام يجلب كل شيء
        } 
        elseif ($user->role === 'owner') {
            // المالك: يجلب العقارات التي تحمل الـ ID الخاص به فقط
            $query->where('user_id', $user->id);
        } 
        elseif ($user->role === 'tenant') {
            // المستأجر: يجلب العقارات المتاحة للاستئجار فقط (حسب الحالة التي تستخدمها)
            $query->where('status', 'متاح'); 
        }

        // 4. جلب الإحصائيات لعرضها في المربعات العلوية في لوحة التحكم
        $totalProperties = (clone $query)->count();
        $availableProperties = (clone $query)->where('status', 'متاح')->count();
        $soldProperties = (clone $query)->where('status', 'مباع')->count();

        // 5. جلب أحدث العقارات للجدول السفلي
        $latestProperties = (clone $query)->orderBy('id', 'desc')->take(5)->get();

        // 6. إرسال البيانات إلى صفحة العرض (Blade)
        return view('dashboard', compact(
            'totalProperties', 
            'availableProperties', 
            'soldProperties', 
            'latestProperties'
        ));
    }
}