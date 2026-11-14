<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>إنشاء حساب | منصة العقارات</title>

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

            font-family:
                "Segoe UI",
                Tahoma,
                Geneva,
                Verdana,
                sans-serif;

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

        /* =========================
           الشريط العلوي
        ========================== */

        .topbar {
            padding: 18px 30px;
            background: rgba(255, 255, 255, 0.97);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);

            box-shadow:
                0 2px 15px
                rgba(15, 23, 42, 0.08);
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

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            box-shadow:
                0 6px 18px
                rgba(79, 70, 229, 0.25);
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

        /* =========================
           الصفحة
        ========================== */

        .register-section {
            flex: 1;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 45px 20px;
        }

        .register-layout {
            width: 100%;
            max-width: 1080px;

            display: grid;
            grid-template-columns: 1fr 500px;

            align-items: stretch;

            overflow: hidden;

            border-radius: 28px;

            box-shadow:
                0 25px 70px
                rgba(15, 23, 42, 0.28);
        }

        /* =========================
           القسم التعريفي
        ========================== */

        .intro-panel {
            color: white;

            padding: 60px 50px;

            display: flex;
            flex-direction: column;
            justify-content: center;

            background:
                rgba(15, 23, 42, 0.35);

            backdrop-filter: blur(8px);
        }

        .intro-icon {
            width: 70px;
            height: 70px;

            border-radius: 22px;

            background:
                rgba(255, 255, 255, 0.15);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 30px;

            margin-bottom: 28px;

            border:
                1px solid
                rgba(255, 255, 255, 0.18);
        }

        .intro-panel h1 {
            font-weight: 900;
            font-size: 38px;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .intro-panel p {
            color:
                rgba(255, 255, 255, 0.82);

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

            color:
                rgba(255, 255, 255, 0.92);
        }

        .feature i {
            width: 30px;
            height: 30px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                rgba(255, 255, 255, 0.14);
        }

        /* =========================
           كرت التسجيل
        ========================== */

        .register-card {
            background: #ffffff;

            padding: 42px;
        }

        .register-heading {
            margin-bottom: 27px;
        }

        .register-heading-icon {
            width: 58px;
            height: 58px;

            border-radius: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 18px;

            color: white;
            font-size: 23px;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            box-shadow:
                0 8px 22px
                rgba(79, 70, 229, 0.24);
        }

        .register-heading h2 {
            font-size: 27px;
            font-weight: 900;

            color: #0f172a;

            margin-bottom: 7px;
        }

        .register-heading p {
            color: #64748b;

            margin: 0;

            font-size: 14px;
        }

        /* =========================
           الحقول
        ========================== */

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

            z-index: 5;

            pointer-events: none;
        }

        .form-control,
        .form-select {
            height: 52px;

            border:
                1px solid #cbd5e1;

            border-radius: 13px;

            padding:
                10px
                46px
                10px
                14px;

            font-size: 15px;

            background: #f8fafc;

            transition:
                all 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            background: #ffffff;

            border-color: #6366f1;

            box-shadow:
                0 0 0 4px
                rgba(99, 102, 241, 0.12);
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc2626;
        }

        .invalid-feedback {
            display: block;

            font-size: 13px;
            font-weight: 600;

            margin-top: 6px;
        }

        /* =========================
           أخطاء
        ========================== */

        .error-box {
            border-radius: 13px;

            border:
                1px solid #fecaca;

            background: #fef2f2;

            color: #b91c1c;

            padding: 13px 15px;

            margin-bottom: 20px;

            font-size: 14px;
            font-weight: 600;
        }

        .error-box ul {
            padding: 0;
            margin: 0;

            list-style: none;
        }

        .error-box li + li {
            margin-top: 6px;
        }

        /* =========================
           الزر
        ========================== */

        .register-button {
            width: 100%;

            border: 0;
            border-radius: 13px;

            padding: 14px 20px;

            font-size: 16px;
            font-weight: 800;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );

            transition:
                all 0.25s ease;

            box-shadow:
                0 8px 20px
                rgba(79, 70, 229, 0.22);
        }

        .register-button:hover {
            color: white;

            transform: translateY(-2px);

            box-shadow:
                0 12px 28px
                rgba(79, 70, 229, 0.32);
        }

        .login-box {
            margin-top: 28px;

            padding-top: 24px;

            border-top:
                1px solid #e2e8f0;

            text-align: center;

            color: #64748b;

            font-size: 14px;
        }

        .login-box a {
            color: #4f46e5;

            font-weight: 800;

            text-decoration: none;
        }

        .login-box a:hover {
            text-decoration: underline;
        }

        /* =========================
           Responsive
        ========================== */

        @media (max-width: 900px) {
            .register-layout {
                max-width: 500px;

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

            .register-section {
                padding: 25px 14px;
            }

            .register-card {
                padding: 32px 22px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    {{-- الشريط العلوي --}}
    <nav class="topbar">

        <div class="topbar-inner">

            <a
                href="{{ url('/') }}"
                class="brand"
            >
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

            <a
                href="{{ url('/') }}"
                class="home-link"
            >
                <i class="fa-solid fa-house"></i>

                الرئيسية
            </a>

        </div>

    </nav>

    <section class="register-section">

        <div class="register-layout">

            {{-- القسم التعريفي --}}
            <div class="intro-panel">

                <div class="intro-icon">
                    <i class="fa-solid fa-house-chimney-user"></i>
                </div>

                <h1>
                    انضم إلى
                    <br>
                    منصة العقارات
                </h1>

                <p>
                    أنشئ حسابك وابدأ باستخدام
                    المنصة للوصول إلى العقارات
                    والعقود والطلبات والخدمات.
                </p>

                <div class="features">

                    <div class="feature">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        ابحث عن العقار المناسب
                    </div>

                    <div class="feature">
                        <i class="fa-solid fa-building"></i>

                        أدر عقاراتك بسهولة
                    </div>

                    <div class="feature">
                        <i class="fa-solid fa-shield-halved"></i>

                        حساب موثّق عبر البريد الإلكتروني
                    </div>

                </div>

            </div>

            {{-- كرت التسجيل --}}
            <div class="register-card">

                <div class="register-heading">

                    <div class="register-heading-icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>

                    <h2>
                        إنشاء حساب جديد
                    </h2>

                    <p>
                        أدخل بياناتك لإنشاء حسابك
                    </p>

                </div>

                {{-- الأخطاء --}}
                @if ($errors->any())

                    <div class="error-box">

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>
                                    <i class="fa-solid fa-circle-exclamation ms-1"></i>

                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form
                    action="{{ route('register') }}"
                    method="POST"
                >

                    @csrf

                    {{-- الاسم --}}
                    <div class="mb-3">

                        <label
                            for="name"
                            class="form-label"
                        >
                            الاسم الكامل
                        </label>

                        <div class="field-wrapper">

                            <i class="fa-regular fa-user field-icon"></i>

                            <input
                                type="text"
                                name="name"
                                id="name"

                                value="{{ old('name') }}"

                                class="form-control @error('name') is-invalid @enderror"

                                placeholder="أدخل اسمك الكامل"

                                autocomplete="name"

                                autofocus

                                required
                            >

                        </div>

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- البريد --}}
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

                                required
                            >

                        </div>

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>
                    {{-- رقم الهاتف --}}
<div class="mb-3">

    <label
        for="phone"
        class="form-label"
    >
        رقم الهاتف
    </label>

    <div class="field-wrapper">

        <i class="fa-solid fa-phone field-icon"></i>

        <input
            type="text"
            name="phone"
            id="phone"

            value="{{ old('phone') }}"

            class="form-control @error('phone') is-invalid @enderror"

            placeholder="أدخل رقم الهاتف"

            autocomplete="tel"

            required
        >

    </div>

    @error('phone')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

</div>


{{-- المدينة --}}
<div class="mb-3">

    <label
        for="city"
        class="form-label"
    >
        المدينة
    </label>

    <div class="field-wrapper">

        <i class="fa-solid fa-city field-icon"></i>

        <input
            type="text"
            name="city"
            id="city"

            value="{{ old('city') }}"

            class="form-control @error('city') is-invalid @enderror"

            placeholder="أدخل المدينة"

            autocomplete="address-level2"

            required
        >

    </div>

    @error('city')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

</div>


{{-- الحي --}}
<div class="mb-3">

    <label
        for="neighborhood"
        class="form-label"
    >
        الحي
    </label>

    <div class="field-wrapper">

        <i class="fa-solid fa-location-dot field-icon"></i>

        <input
            type="text"
            name="neighborhood"
            id="neighborhood"

            value="{{ old('neighborhood') }}"

            class="form-control @error('neighborhood') is-invalid @enderror"

            placeholder="أدخل الحي"

            autocomplete="address-level3"

            required
        >

    </div>

    @error('neighborhood')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

</div>

                    {{-- نوع الحساب --}}
                    <div class="mb-3">

                        <label
                            for="role"
                            class="form-label"
                        >
                            نوع الحساب
                        </label>

                        <div class="field-wrapper">

                            <i class="fa-solid fa-briefcase field-icon"></i>

                            <select
                                name="role"
                                id="role"

                                class="form-select @error('role') is-invalid @enderror"

                                required
                            >

                                <option
                                    value=""
                                    disabled
                                    {{ old('role') ? '' : 'selected' }}
                                >
                                    اختر نوع الحساب...
                                </option>

                                <option
                                    value="buyer"
                                    {{ old('role') === 'buyer' ? 'selected' : '' }}
                                >
                                    مشتري / باحث عن عقار
                                </option>

                                <option
                                    value="agent"
                                    {{ old('role') === 'agent' ? 'selected' : '' }}
                                >
                                    صاحب عقار / مكتب عقاري
                                </option>

                            </select>

                        </div>

                        @error('role')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- كلمة المرور --}}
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

                                placeholder="8 أحرف على الأقل"

                                autocomplete="new-password"

                                required
                            >

                        </div>

                        @error('password')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                    {{-- تأكيد كلمة المرور --}}
                    <div class="mb-4">

                        <label
                            for="password_confirmation"
                            class="form-label"
                        >
                            تأكيد كلمة المرور
                        </label>

                        <div class="field-wrapper">

                            <i class="fa-solid fa-shield-halved field-icon"></i>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"

                                class="form-control"

                                placeholder="أعد إدخال كلمة المرور"

                                autocomplete="new-password"

                                required
                            >

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="register-button"
                    >

                        <i class="fa-solid fa-user-plus ms-1"></i>

                        إنشاء الحساب

                    </button>

                </form>

                <div class="login-box">

                    لديك حساب بالفعل؟

                    <a href="{{ route('login') }}">
                        تسجيل الدخول
                    </a>

                </div>

            </div>

        </div>

    </section>

</div>

</body>
</html>