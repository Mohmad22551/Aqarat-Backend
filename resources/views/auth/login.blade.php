<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تسجيل الدخول | منصة العقارات</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background:
                linear-gradient(
                    135deg,
                    rgba(67, 56, 202, 0.96),
                    rgba(109, 40, 217, 0.91)
                ),
                url("https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=85")
                center / cover no-repeat fixed;
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* الشريط العلوي */
        .topbar {
            padding: 18px 30px;
            background: rgba(255, 255, 255, 0.97);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 2px 15px rgba(15, 23, 42, 0.08);
        }

        .topbar-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #1e293b;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 21px;
            background: linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.25);
        }

        .brand-title {
            font-size: 19px;
            font-weight: 800;
            margin: 0;
        }

        .brand-subtitle {
            margin: 2px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        .home-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            color: #475569;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .home-link:hover {
            color: #4f46e5;
        }

        /* محتوى الصفحة */
        .login-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        .login-layout {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 1fr 470px;
            align-items: stretch;
            overflow: hidden;
            border-radius: 28px;
            box-shadow: 0 25px 70px rgba(15, 23, 42, 0.28);
        }

        /* الجهة التعريفية */
        .intro-panel {
            color: white;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(8px);
        }

        .intro-icon {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 28px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .intro-panel h1 {
            font-weight: 900;
            font-size: 38px;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .intro-panel p {
            color: rgba(255, 255, 255, 0.82);
            font-size: 16px;
            line-height: 2;
            margin-bottom: 0;
        }

        .features {
            margin-top: 35px;
            display: grid;
            gap: 14px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.92);
        }

        .feature i {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.14);
        }

        /* كرت الدخول */
        .login-card {
            background: #ffffff;
            padding: 50px 42px;
        }

        .login-heading {
            margin-bottom: 30px;
        }

        .login-heading-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            color: white;
            font-size: 23px;
            background: linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );
            box-shadow: 0 8px 22px rgba(79, 70, 229, 0.24);
        }

        .login-heading h2 {
            font-size: 27px;
            font-weight: 900;
            color: #0f172a;
            margin-bottom: 7px;
        }

        .login-heading p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .field-wrapper {
            position: relative;
        }

        .field-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 2;
        }

        .form-control {
            height: 52px;
            border: 1px solid #cbd5e1;
            border-radius: 13px;
            padding: 10px 46px 10px 14px;
            font-size: 15px;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .invalid-feedback {
            font-weight: 600;
        }

        .remember-row {
            margin-top: 18px;
            margin-bottom: 25px;
        }

        .form-check-input {
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .form-check-label {
            font-size: 14px;
            color: #64748b;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            border: 0;
            border-radius: 13px;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 800;
            color: white;
            background: linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );
            transition: all 0.25s ease;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.22);
        }

        .login-button:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.32);
        }

        .register-box {
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .register-box a {
            color: #4f46e5;
            font-weight: 800;
            text-decoration: none;
        }

        .register-box a:hover {
            text-decoration: underline;
        }

        .error-box {
            border-radius: 13px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
            padding: 13px 15px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .login-layout {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .intro-panel {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .topbar {
                padding: 14px 16px;
            }

            .brand-subtitle {
                display: none;
            }

            .login-section {
                padding: 25px 14px;
            }

            .login-card {
                padding: 35px 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <nav class="topbar">
        <div class="topbar-inner">

            <a href="{{ url('/') }}" class="brand">
                <div class="brand-logo">
                    <i class="fa-solid fa-building"></i>
                </div>

                <div>
                    <p class="brand-title">
                        منصة العقارات
                    </p>

                    <p class="brand-subtitle">
                        لإدارة وتسويق العقارات
                    </p>
                </div>
            </a>

            <a href="{{ url('/') }}" class="home-link">
                <i class="fa-solid fa-house"></i>
                الرئيسية
            </a>

        </div>
    </nav>

    <section class="login-section">

        <div class="login-layout">

            <div class="intro-panel">

                <div class="intro-icon">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>

                <h1>
                    أهلاً بك في
                    <br>
                    منصة العقارات
                </h1>

                <p>
                    سجّل دخولك للوصول إلى حسابك
                    ومتابعة العقارات والعقود والفواتير
                    والطلبات بكل سهولة.
                </p>

                <div class="features">

                    <div class="feature">
                        <i class="fa-solid fa-building"></i>
                        إدارة العقارات بسهولة
                    </div>

                    <div class="feature">
                        <i class="fa-solid fa-file-contract"></i>
                        متابعة العقود والفواتير
                    </div>

                    <div class="feature">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        متابعة طلبات الصيانة
                    </div>

                </div>

            </div>

            <div class="login-card">

                <div class="login-heading">

                    <div class="login-heading-icon">
                        <i class="fa-solid fa-right-to-bracket"></i>
                    </div>

                    <h2>
                        تسجيل الدخول
                    </h2>

                    <p>
                        أدخل بيانات حسابك للمتابعة
                    </p>

                </div>

                @if ($errors->any())
                    <div class="error-box">
                        <i class="fa-solid fa-circle-exclamation ms-1"></i>

                        @if ($errors->has('email'))
                            {{ $errors->first('email') }}
                        @elseif ($errors->has('password'))
                            {{ $errors->first('password') }}
                        @else
                            يرجى التأكد من البيانات المدخلة.
                        @endif
                    </div>
                @endif

                <form
                    action="{{ url('/login') }}"
                    method="POST"
                >
                    @csrf

                    <div class="mb-3">

                        <label
                            for="email"
                            class="form-label"
                        >
                            البريد الإلكتروني
                        </label>

                        <div class="field-wrapper">

                            <i class="fa-regular fa-envelope field-icon"></i>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="example@mail.com"
                                autocomplete="email"
                                autofocus
                                required
                            >

                        </div>

                        @error('email')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label
                            for="password"
                            class="form-label"
                        >
                            كلمة المرور
                        </label>

                        <div class="field-wrapper">

                            <i class="fa-solid fa-lock field-icon"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="أدخل كلمة المرور"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="remember-row">

                        <div class="form-check">

                            <input
                                type="checkbox"
                                name="remember"
                                id="remember"
                                class="form-check-input"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            <label
                                for="remember"
                                class="form-check-label"
                            >
                                تذكرني على هذا الجهاز
                            </label>

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="login-button"
                    >
                        <i class="fa-solid fa-right-to-bracket ms-1"></i>

                        تسجيل الدخول
                    </button>

                </form>

                <div class="register-box">

                    ليس لديك حساب؟

                    <a href="{{ url('/register') }}">
                        إنشاء حساب جديد
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

</body>
</html>