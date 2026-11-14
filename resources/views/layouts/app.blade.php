<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة العقارات</title>
    
    <!-- Font Awesome (مهم جداً لظهور أيقونات القائمة الجانبية واللوحة) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- 💡 Bootstrap 4 RTL (تم حذف الإصدار الخامس لمنع التعارض) -->
    <link rel="stylesheet" href="https://cdn.rtlcss.com/bootstrap/v4.5.3/css/bootstrap.min.css">
    
    <!-- AdminLTE 3 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.rtl.min.css">

    <style>
        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --gradient: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            --border-radius: 15px;
        }

        body {
            background-color: #f5f7fa;
            font-family: 'Cairo', sans-serif;
            text-align: right; /* ضمان محاذاة كل شيء لليمين */
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: var(--gradient) !important;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
        }

        .btn-primary {
            background: var(--gradient);
            border: none;
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }

        .btn-outline-secondary {
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            border: 2px solid #dee2e6;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background-color: #f8f9fa;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
        }

        .form-label {
            color: var(--dark-color);
            font-weight: 600;
        }

        .required:after {
            content: " *";
            color: var(--danger-color);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #ced4da;
        }

        @font-face {
            font-family: 'Cairo';
            src: url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        }
        /* =========================
   Public Navbar
========================= */

.public-navbar {
    position: relative;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.98);
    border-bottom: 1px solid #e2e8f0;
    box-shadow: 0 2px 14px rgba(15, 23, 42, 0.07);
}

.public-navbar-inner {
    max-width: 1180px;
    min-height: 82px;
    margin: 0 auto;
    padding: 0 22px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.public-brand {
    display: flex;
    align-items: center;
    gap: 11px;

    color: #0f172a;
    text-decoration: none !important;
}

.public-brand:hover {
    color: #4f46e5;
}

.public-brand-icon {
    width: 44px;
    height: 44px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    color: white;
    font-size: 20px;

    background: linear-gradient(
        135deg,
        #4f46e5,
        #7c3aed
    );
}

.public-brand-title {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
}

.public-nav-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.public-login-btn,
.public-register-btn,
.public-dashboard-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-height: 46px;
    padding: 0 20px;

    border-radius: 13px;

    font-weight: 700;

    text-decoration: none !important;

    transition: 0.2s ease;
}

.public-login-btn {
    border: 1px solid #6366f1;
    background: white;
    color: #4f46e5;
}

.public-login-btn:hover {
    background: #eef2ff;
    color: #4338ca;
}

.public-register-btn,
.public-dashboard-btn {
    border: none;

    color: white !important;

    background: linear-gradient(
        135deg,
        #4f46e5,
        #7c3aed
    );

    box-shadow:
        0 6px 18px
        rgba(79, 70, 229, 0.20c3aed
    );

    box-shadow:
        0 6px 18px
        rgba(79, 70, 229, 0.20);
}

.public-register-btn:hover,
.public-dashboard-btn:hover {
    transform: translateY(-2px);
}

.public-user-name {
    color: #475569;
    font-weight: 700;
}

.public-logout-btn {
    min-height: 46px;

    padding: 0 17px;

    border: 1px solid #e2e8f0;
    border-radius: 13px;

    background: white;
    color: #64748b;

    font-weight: 700;
}

.public-logout-btn:hover {
    background: #f8fafc;
    color: #dc2626;
}

@media (max-width: 650px) {
    .public-navbar-inner {
        min-height: 70px;
        padding: 0 14px;
    }

    .public-brand-title {
        display: none;
    }

    .public-user-name {
        display: none;
    }

    .public-login-btn,
    .public-register-btn,
    .public-dashboard-btn,
    .public-logout-btn {
        padding-left: 13px;
        padding-right: 13px;
        font-size: 13px;
    }
}
    </style>
</head>
<!-- 💡 أضفنا كلاسات AdminLTE الأساسية للـ body لتعمل القائمة الجانبية -->
<body class="hold-transition sidebar-mini rtl">
    <nav class="public-navbar">
    <div class="public-navbar-inner">

        <a
            href="{{ url('/') }}"
            class="public-brand"
        >
            <div class="public-brand-icon">
                <i class="fas fa-building"></i>
            </div>

            <p class="public-brand-title">
                منصة العقارات
            </p>
        </a>

        <div class="public-nav-actions">

            @guest

                <a
                    href="{{ route('login') }}"
                    class="public-login-btn"
                >
                    <i class="fas fa-sign-in-alt"></i>

                    دخول
                </a>

                <a
                    href="{{ route('register') }}"
                    class="public-register-btn"
                >
                    <i class="fas fa-user-plus"></i>

                    تسجيل
                </a>

            @else

                <span class="public-user-name">
                    مرحباً، {{ auth()->user()->name }}
                </span>

                @php
                    $dashboardUrl = match(auth()->user()->role) {
                        'admin' => route('admin.react.dashboard'),
                        'owner' => route('owner.react.dashboard'),
                        'user' => route('user.react.dashboard'),
                        default => url('/react-properties'),
                    };
                @endphp

                <a
                    href="{{ $dashboardUrl }}"
                    class="public-dashboard-btn"
                >
                    <i class="fas fa-th-large"></i>

                    لوحة التحكم
                </a>

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    class="m-0"
                >
                    @csrf

                    <button
                        type="submit"
                        class="public-logout-btn"
                    >
                        <i class="fas fa-sign-out-alt"></i>

                        خروج
                    </button>
                </form>

            @endguest

        </div>

    </div>
</nav>
    <div class="wrapper">
        <!-- هنا سيتم حقن كود الداشبورد الخاص بك -->
        @yield('content')
    </div>

    <!-- 💡 استدعاء ملفات الجافاسكربت الصحيحة المطلوبة لـ AdminLTE -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>