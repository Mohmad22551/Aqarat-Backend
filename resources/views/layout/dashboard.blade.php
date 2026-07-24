<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العقارات | لوحة التحكم</title>
    
    <!-- خط تجوال الأنيق -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --primary-soft: rgba(67, 97, 238, 0.1);
            --sidebar-bg: #1e1e2d;
            --sidebar-hover: #2b2b40;
            --bg-body: #f4f5f8;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--bg-body);
            overflow-x: hidden;
        }

        /* --- القائمة الجانبية --- */
        .sidebar {
            width: 280px;
            position: fixed;
            top: 0;
            right: 0;
            height: 100vh;
            background-color: var(--sidebar-bg);
            color: #a2a3b7;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-brand {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            text-decoration: none;
        }

        .sidebar-nav {
            list-style: none;
            padding: 1.5rem 1rem;
            margin: 0;
        }

        .sidebar-nav li { margin-bottom: 0.5rem; }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            color: #a2a3b7;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-nav a i {
            margin-left: 15px;
            font-size: 1.2rem;
            width: 25px;
            text-align: center;
        }

        .sidebar-nav a:hover, .sidebar-nav a.active {
            background-color: var(--sidebar-hover);
            color: var(--primary);
        }

        /* --- المحتوى الرئيسي --- */
        .main-content {
            margin-right: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        /* --- التجاوب مع الشاشات الصغيرة --- */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(100%); }
            .main-content { margin-right: 0; padding: 1rem; }
        }
    </style>
</head>
<body>

    <!-- استدعاء القائمة الجانبية من ملفك المستقل -->
    @include('layout.section.sidbar')

    <!-- مساحة المحتوى -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>