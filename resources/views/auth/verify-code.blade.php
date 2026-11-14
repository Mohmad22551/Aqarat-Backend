<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>تأكيد البريد الإلكتروني</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family:
                "Segoe UI",
                Tahoma,
                Geneva,
                Verdana,
                sans-serif;

            background:
                linear-gradient(
                    135deg,
                    rgba(67, 56, 202, 0.95),
                    rgba(109, 40, 217, 0.92)
                ),
                url("https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=85")
                center / cover no-repeat fixed;
        }

        .verification-card {
            width: 100%;
            max-width: 480px;
            background: white;
            border-radius: 28px;
            padding: 42px;
            box-shadow:
                0 25px 70px
                rgba(15, 23, 42, 0.3);
        }

        .icon-box {
            width: 72px;
            height: 72px;
            margin: 0 auto 20px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );
        }

        h1 {
            color: #0f172a;
            font-size: 27px;
            font-weight: 900;
        }

        .description {
            color: #64748b;
            line-height: 1.8;
        }

        .email {
            color: #4f46e5;
            font-weight: 800;
            direction: ltr;
            display: inline-block;
        }

        .code-input {
            height: 65px;
            border-radius: 15px;
            text-align: center;
            direction: ltr;
            letter-spacing: 12px;
            font-size: 28px;
            font-weight: 900;
            color: #0f172a;
            border: 2px solid #cbd5e1;
        }

        .code-input:focus {
            border-color: #6366f1;
            box-shadow:
                0 0 0 4px
                rgba(99, 102, 241, 0.12);
        }

        .verify-button {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px;
            font-weight: 800;
            color: white;

            background:
                linear-gradient(
                    135deg,
                    #4f46e5,
                    #7c3aed
                );
        }

        .resend-button {
            border: 0;
            background: transparent;
            color: #4f46e5;
            font-weight: 800;
        }

        .alert {
            border-radius: 14px;
        }

        @media (max-width: 576px) {
            .verification-card {
                padding: 30px 22px;
            }

            .code-input {
                letter-spacing: 8px;
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="verification-card">

    <div class="text-center">

        <div class="icon-box">
            <i class="fa-solid fa-envelope-circle-check"></i>
        </div>

        <h1>
            تأكيد البريد الإلكتروني
        </h1>

        <p class="description mt-3">
            أرسلنا رمز تحقق مكوناً من
            6 أرقام إلى
        </p>

        <p class="email">
            {{ $email }}
        </p>

        <p class="small text-muted">
            الرمز صالح لمدة 10 دقائق.
        </p>

    </div>

    @if (session('success'))
        <div class="alert alert-success mt-4">
            <i class="fa-solid fa-circle-check ms-1"></i>

            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mt-4">
            @foreach ($errors->all() as $error)
                <div>
                    <i class="fa-solid fa-circle-exclamation ms-1"></i>
                    {{ $error }}
                </div>
            @endforeach
        </div>
    @endif

    <form
        action="{{ route('verification.code.verify') }}"
        method="POST"
        class="mt-4"
    >
        @csrf

        <label
            for="code"
            class="form-label fw-bold"
        >
            رمز التحقق
        </label>

        <input
            type="text"
            name="code"
            id="code"
            class="form-control code-input"
            maxlength="6"
            inputmode="numeric"
            pattern="[0-9]{6}"
            autocomplete="one-time-code"
            placeholder="000000"
            required
            autofocus
        >

        <button
            type="submit"
            class="verify-button mt-4"
        >
            <i class="fa-solid fa-check ms-1"></i>

            تأكيد الحساب
        </button>

    </form>

    <div class="text-center mt-4">

        <p class="text-muted small mb-2">
            لم يصلك الرمز؟
        </p>

        <form
            action="{{ route('verification.code.resend') }}"
            method="POST"
        >
            @csrf

            <button
                type="submit"
                class="resend-button"
            >
                <i class="fa-solid fa-rotate-right ms-1"></i>

                إعادة إرسال الرمز
            </button>
        </form>

    </div>

</div>

</body>
</html>