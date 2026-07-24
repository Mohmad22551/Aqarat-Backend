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
    </style>
</head>
<!-- 💡 أضفنا كلاسات AdminLTE الأساسية للـ body لتعمل القائمة الجانبية -->
<body class="hold-transition sidebar-mini rtl">
    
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