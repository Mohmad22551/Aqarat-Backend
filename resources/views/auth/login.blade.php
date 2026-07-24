<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - عقارات فاخرة</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            /* نفس الخلفية العقارية المتناسقة لتوحيد الهوية البصرية */
            background: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.8)), 
                        url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            max-width: 440px;
            margin: 40px auto;
        }
        
        .card {
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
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
        
        .form-control {
            border-color: #cbd5e1;
            padding: 10px 12px;
            font-size: 0.95rem;
            border-top-left-radius: 10px !important;
            border-bottom-left-radius: 10px !important;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }
        
        .form-control:focus {
            border-color: #10b981; /* لون أخضر هادئ يناسب تسجيل الدخول الحذر */
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }
        
        /* تجميل زر الدخول */
        .btn-submit {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
            opacity: 0.95;
        }
        
        .brand-icon {
            font-size: 2.5rem;
            color: #10b981;
            margin-bottom: 10px;
        }
        
        .alert-danger {
            border-radius: 10px;
            font-size: 0.9rem;
        }
        
        .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card p-4 mx-2 mx-md-0">
        
        <div class="text-center mb-4">
            <div class="brand-icon">
                <i class="fa-solid fa-key"></i>
            </div>
            <h4 class="fw-bold text-dark m-0">مرحباً بك مجدداً</h4>
            <p class="text-muted small mt-1">الرجاء إدخال بياناتك للدخول إلى حسابك</p>
        </div>

        @if ($errors->has('email'))
            <div class="alert alert-danger text-center py-2 px-3 mb-3">
                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first('email') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="example@mail.com">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="********">
                </div>
            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check text-end">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label text-muted small" for="remember">تذكرني على هذا الجهاز</label>
                </div>
                </div>

            <button type="submit" class="btn btn-submit w-100 fw-bold">
                <i class="fa-solid fa-right-to-bracket me-1"></i> تسجيل الدخول
            </button>

            <div class="text-center mt-4 pt-2 border-top">
                <p class="mb-0 text-muted small">ليس لديك حساب؟ <a href="{{ url('/register') }}" class="text-decoration-none fw-bold text-primary">أنشئ حسابك الآن</a></p>
            </div>
        </form>
    </div>
</div>

</body>
</html>