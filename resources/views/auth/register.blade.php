<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد - عقارات فاخرة</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            /* خلفية عقارية أنيقة مع طبقة داكنة مدمجة لزيادة التباين */
            background: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.8)), 
                        url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .register-container {
            max-width: 480px;
            margin: 40px auto;
        }
        
        .card {
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease;
        }
        
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        
        /* تنسيق الحقول المدمجة مع الأيقونات */
        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #94a3b8;
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }
        
        .form-control, .form-select {
            border-color: #cbd5e1;
            padding: 10px 12px;
            font-size: 0.95rem;
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
            background-color: #fff;
        }
        
        /* تجميل زر التسجيل */
        .btn-submit {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 99, 234, 0.4);
            opacity: 0.95;
        }
        
        .brand-icon {
            font-size: 2.5rem;
            color: #0ea5e9;
            margin-bottom: 10px;
        }
        
        .alert-danger {
            border-radius: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container register-container">
    <div class="card p-4 mx-2 mx-md-0">
        
        <div class="text-center mb-4">
            <div class="brand-icon">
                <i class="fa-solid fa-house-chimney-user"></i>
            </div>
            <h4 class="fw-bold text-dark m-0">انضم إلى منصتنا العقارية</h4>
            <p class="text-muted small mt-1">أنشئ حسابك المجاني اليوم وابدأ رحلتك</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 mb-3">
                <ul class="mb-0 ps-0 list-unstyled">
                    @foreach ($errors->all() as $error)
                        <li><i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">الاسم الكامل</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="أدخل اسمك الكامل">
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="example@mail.com">
                </div>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label text-primary">نوع الحساب</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-briefcase"></i></span>
                    <select name="role" id="role" class="form-select" required>
                        <option value="" disabled selected>اختر الغرض من الحساب...</option>
                        <option value="buyer" {{ old('role') == 'buyer' ? 'selected' : '' }}>مشتري / باحث عن عقار</option>
                        <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>صاحب عقار / مكتب عقاري</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="********">
                </div>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="********">
                </div>
            </div>

            <button type="submit" class="btn btn-submit w-100 fw-bold mt-2">
                <i class="fa-solid fa-user-plus me-1"></i> تسجيل حساب جديد
            </button>

            <div class="text-center mt-4 pt-2 border-top">
    <p class="mb-0 text-muted small">
        لديك حساب بالفعل؟ 
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">تسجيل الدخول من هنا</a>
    </p>
</div>