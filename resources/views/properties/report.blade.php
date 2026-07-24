<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير جرد العقارات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #fff; }
        .report-header { border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        /* إخفاء زر الطباعة عند تحويل الصفحة لـ PDF أو طباعتها */
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="p-5">

    <div class="d-flex justify-content-between align-items-center report-header">
        <div>
            <h2 class="fw-bold">نظام إدارة العقارات | برو</h2>
            <p class="mb-0 text-muted">تقرير جرد الأملاك الشامل</p>
        </div>
        <div>
            <!-- زر الطباعة السحري -->
            <button onclick="window.print()" class="btn btn-primary no-print">
                طباعة التقرير / حفظ كـ PDF
            </button>
        </div>
    </div>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>رقم العقار</th>
                <th>العنوان</th>
                <th>النوع</th>
                <th>المدينة</th>
                <th>السعر (ر.س)</th>
                <th>تاريخ الإضافة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $property)
            <tr>
                <td>{{ $property->id }}</td>
                <td class="text-start">{{ $property->address }}</td>
                <td>{{ $property->type }}</td>
                <td>{{ $property->city }}</td>
                <td class="fw-bold">{{ number_format($property->price) }}</td>
                <td>{{ \Carbon\Carbon::parse($property->created_at)->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4 text-start no-print">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">العودة للوحة التحكم</a>
    </div>

</body>
</html>