<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only(
            'email',
            'password'
        );

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = $request->user();

            return match ($user->role) {
                'admin' => redirect()
                    ->route('admin.react.dashboard'),

                'owner' => redirect()
                    ->route('owner.react.dashboard'),

                'user' => redirect()
                    ->route('user.react.dashboard'),

                default => redirect('/react-properties'),
            };
        }

        return back()->withErrors([
            'email' => 'البيانات غير صحيحة',
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'neighborhood' => [
                'required',
                'string',
                'max:100',
            ],

            'role' => [
                'required',
                'in:buyer,agent',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' =>
                'الاسم مطلوب.',

            'email.required' =>
                'البريد الإلكتروني مطلوب.',

            'email.email' =>
                'صيغة البريد الإلكتروني غير صحيحة.',

            'email.unique' =>
                'هذا البريد الإلكتروني مستخدم مسبقاً.',

            'phone.required' =>
                'رقم الهاتف مطلوب.',

            'city.required' =>
                'المدينة مطلوبة.',

            'neighborhood.required' =>
                'الحي مطلوب.',

            'role.required' =>
                'يرجى اختيار نوع الحساب.',

            'role.in' =>
                'نوع الحساب غير صحيح.',

            'password.required' =>
                'كلمة المرور مطلوبة.',

            'password.min' =>
                'كلمة المرور يجب ألا تقل عن 8 أحرف.',

            'password.confirmed' =>
                'تأكيد كلمة المرور غير مطابق.',
        ]);

        $role = match ($validated['role']) {
            'buyer' => 'user',
            'agent' => 'owner',
        };

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'neighborhood' => $validated['neighborhood'],

            'password' => Hash::make(
                $validated['password']
            ),

            'role' => $role,

            'email_verified_at' => null,
        ]);
 
        Role::firstOrCreate([
            'name' => $user->role,
            'guard_name' => 'web',
        ]);
        $user->forceFill([
            'role' => $role,
        ])->save();

        $user->syncRoles([
            $user->role,
        ]);


        $this->sendVerificationCode(
            $request,
            $user
        );

        return redirect()
            ->route('verification.code.form')
            ->with(
                'success',
                'تم إرسال رمز التحقق إلى بريدك الإلكتروني.'
            );
    }
    public function showEmailVerificationForm(
        Request $request
    ) {
        $userId = $request->session()
            ->get('verification_user_id');

        if (!$userId) {
            return redirect()
                ->route('register');
        }

        $user = User::find($userId);

        if (!$user) {
            $request->session()->forget([
                'verification_user_id',
                'verification_code_hash',
                'verification_code_expires_at',
            ]);

            return redirect()
                ->route('register');
        }

        if ($user->email_verified_at) {
            return redirect()
                ->route('login');
        }

        return view(
            'auth.verify-code',
            [
                'email' => $user->email,
            ]
        );
    }

    public function verifyEmailCode(
        Request $request
    ) {
        $validated = $request->validate([
            'code' => [
                'required',
                'digits:6',
            ],
        ], [
            'code.required' =>
                'يرجى إدخال رمز التحقق.',

            'code.digits' =>
                'رمز التحقق يجب أن يتكون من 6 أرقام.',
        ]);

        $userId = $request->session()
            ->get('verification_user_id');

        $codeHash = $request->session()
            ->get('verification_code_hash');

        $expiresAt = $request->session()
            ->get('verification_code_expires_at');

        if (
            !$userId ||
            !$codeHash ||
            !$expiresAt
        ) {
            return redirect()
                ->route('register')
                ->withErrors([
                    'code' =>
                        'انتهت جلسة التحقق. يرجى التسجيل من جديد.',
                ]);
        }

        if (now()->timestamp > $expiresAt) {
            return back()->withErrors([
                'code' =>
                    'انتهت صلاحية رمز التحقق. اطلب رمزاً جديداً.',
            ]);
        }

        if (
            !Hash::check(
                $validated['code'],
                $codeHash
            )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'code' =>
                        'رمز التحقق غير صحيح.',
                ]);
        }

        $user = User::findOrFail($userId);

        $user->forceFill([
            'email_verified_at' => now(),
        ])->save();

        $request->session()->forget([
            'verification_user_id',
            'verification_code_hash',
            'verification_code_expires_at',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return match ($user->role) {
            'owner' => redirect()
                ->route('owner.react.dashboard'),

            'user' => redirect()
                ->route('user.react.dashboard'),

            default => redirect('/react-properties'),
        };
    }

    public function resendEmailVerificationCode(
        Request $request
    ) {
        $userId = $request->session()
            ->get('verification_user_id');

        if (!$userId) {
            return redirect()
                ->route('register');
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()
                ->route('register');
        }

        if ($user->email_verified_at) {
            return redirect()
                ->route('login');
        }

        $this->sendVerificationCode(
            $request,
            $user
        );

        return back()->with(
            'success',
            'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني.'
        );
    }

    private function sendVerificationCode(
        Request $request,
        User $user
    ): void {
        $code = (string) random_int(
            100000,
            999999
        );

        /*
         * نخزن نسخة مشفرة من الكود داخل Session.
         * مدة الصلاحية 10 دقائق.
         */
        $request->session()->put([
            'verification_user_id' =>
                $user->id,

            'verification_code_hash' =>
                Hash::make($code),

            'verification_code_expires_at' =>
                now()->addMinutes(10)->timestamp,
        ]);

        Mail::raw(
            "مرحباً {$user->name}\n\n"
            . "رمز تأكيد بريدك الإلكتروني هو:\n\n"
            . "{$code}\n\n"
            . "صلاحية هذا الرمز 10 دقائق.\n"
            . "إذا لم تقم بإنشاء هذا الحساب فتجاهل الرسالة.",
            function ($message) use ($user) {
                $message
                    ->to(
                        $user->email,
                        $user->name
                    )
                    ->subject(
                        'رمز تأكيد البريد الإلكتروني'
                    );
            }
        );
    }
}