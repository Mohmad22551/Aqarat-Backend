<?php

namespace App\Http\Controllers;

use App\Models\User; // <-- تأكد من استدعاء موديل المستخدم هنا
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException; // <-- استدعاء QueryException للتعامل مع الأخطاء

class AuthController extends Controller
{
    // دالة تسجيل الدخول الحالية الخاصة بك
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'البيانات غير صحيحة',
        ]);
    }

    // --- الدالة الجديدة المسؤولة عن تسجيل المستخدمين ومنحهم الأدوار ---
    public function register(Request $request)
    {
        // 1. التحقق من البيانات المدخلة ونوع الحساب المختار
      

         try {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('dashboard')->with('success', 'تم التسجيل بنجاح!');

    } catch (QueryException $e) {
        // فحص رمز الخطأ، الرمز 1062 يرمز للقيم المكررة في MySQL
        $errorCode = $e->errorInfo[1] ?? null;
        if ($errorCode == 1062) {
            // إرجاع المستخدم للخلف مع إظهار رسالة خطأ مخصصة
            return back()->withErrors(['email' => 'هذا البريد الإلكتروني مستخدم بالفعل.']);
        }
                throw $e;
    }
        
        $user->assignRole($request->role);

       
        Auth::login($user);

        // 5. التوجيه إلى لوحة التحكم
        return redirect('/dashboard');
    }
    
}