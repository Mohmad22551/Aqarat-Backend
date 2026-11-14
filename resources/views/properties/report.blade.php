<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تقرير العقارات الشهري</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @php
        $monthNames = [
            1 => 'كانون الثاني',
            2 => 'شباط',
            3 => 'آذار',
            4 => 'نيسان',
            5 => 'أيار',
            6 => 'حزيران',
            7 => 'تموز',
            8 => 'آب',
            9 => 'أيلول',
            10 => 'تشرين الأول',
            11 => 'تشرين الثاني',
            12 => 'كانون الأول',
        ];

        $selectedMonthName =
            $monthNames[$month] ?? '';
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
            font-family: Tahoma, Arial, sans-serif;
        }

        .page {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 20px;
        }

        /* أدوات التحكم */
        .toolbar {
            margin-bottom: 25px;
            padding: 20px;

            display: flex;
            flex-wrap: wrap;
            align-items: end;
            justify-content: space-between;
            gap: 20px;

            background: white;

            border: 1px solid #e2e8f0;
            border-radius: 18px;

            box-shadow:
                0 5px 20px rgba(15, 23, 42, 0.06);
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: end;
        }

        .filter-group label {
            display: block;

            margin-bottom: 6px;

            color: #64748b;

            font-size: 13px;
            font-weight: 700;
        }

        .filter-control {
            min-width: 150px;
            height: 44px;

            padding: 0 13px;

            border: 1px solid #cbd5e1;
            border-radius: 10px;

            background: white;
        }

        .filter-button,
        .print-button,
        .back-button {
            height: 44px;

            padding: 0 18px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            border: 0;
            border-radius: 10px;

            font-weight: 700;
            text-decoration: none;
        }

        .filter-button {
            color: white;

            background:
                linear-gradient(135deg,
                    #4f46e5,
                    #7c3aed);
        }

        .print-button {
            color: white;
            background: #0f172a;
        }

        .back-button {
            color: #334155;
            background: #e2e8f0;
        }

        /* ورقة التقرير */
        .report-paper {
            padding: 35px;

            background: white;

            border-radius: 20px;

            box-shadow:
                0 10px 35px rgba(15, 23, 42, 0.08);
        }

        .report-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 30px;

            padding-bottom: 22px;

            border-bottom: 3px solid #4f46e5;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-icon {
            width: 60px;
            height: 60px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 16px;

            color: white;
            font-size: 25px;

            background:
                linear-gradient(135deg,
                    #4f46e5,
                    #7c3aed);
        }

        .brand-section h1 {
            margin: 0;

            font-size: 27px;
            font-weight: 900;
        }

        .brand-section p {
            margin: 5px 0 0;
            color: #64748b;
        }

        .report-period {
            padding: 12px 18px;

            text-align: center;

            border-radius: 12px;

            background: #eef2ff;

            color: #4338ca;
        }

        .report-period small {
            display: block;

            margin-bottom: 4px;

            color: #64748b;
        }

        .report-period strong {
            font-size: 18px;
        }

        /* عنوان التقرير */
        .report-title {
            margin: 28px 0;

            text-align: center;
        }

        .report-title h2 {
            margin-bottom: 7px;

            font-size: 26px;
            font-weight: 900;
        }

        .report-title p {
            margin: 0;
            color: #64748b;
        }

        /* الإحصائيات */
        .statistics {
            margin-bottom: 28px;

            display: grid;
            grid-template-columns:
                repeat(5, minmax(0, 1fr));

            gap: 12px;
        }

        .stat-box {
            padding: 17px;

            text-align: center;

            border: 1px solid #e2e8f0;
            border-radius: 14px;

            background: #f8fafc;
        }

        .stat-box .label {
            margin-bottom: 7px;

            color: #64748b;

            font-size: 12px;
            font-weight: 700;
        }

        .stat-box .value {
            color: #0f172a;

            font-size: 22px;
            font-weight: 900;
        }

        .stat-box .small-value {
            font-size: 17px;
        }

        /* الجدول */
        .table-title {
            margin-bottom: 12px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-title h3 {
            margin: 0;

            font-size: 18px;
            font-weight: 900;
        }

        .table-title span {
            color: #64748b;
            font-size: 13px;
        }

        .report-table {
            width: 100%;

            border-collapse: collapse;

            font-size: 13px;
        }

        .report-table thead th {
            padding: 12px 8px;

            background: #0f172a;
            color: white;

            border: 1px solid #334155;

            text-align: center;

            white-space: nowrap;
        }

        .report-table tbody td {
            padding: 11px 8px;

            border: 1px solid #dbe1ea;

            text-align: center;

            vertical-align: middle;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .property-address {
            text-align: right !important;
        }

        .price {
            font-weight: 800;
            white-space: nowrap;
        }

        .badge-custom {
            display: inline-block;

            padding: 5px 9px;

            border-radius: 999px;

            font-size: 11px;
            font-weight: 800;
        }

        .sale {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .rent {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .approved {
            background: #d1fae5;
            color: #047857;
        }

        .pending {
            background: #fef3c7;
            color: #b45309;
        }

        .rejected {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty-report {
            padding: 50px !important;
            color: #64748b;
        }

        /* التذييل */
        .report-footer {
            margin-top: 30px;
            padding-top: 18px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            border-top: 1px solid #cbd5e1;

            color: #64748b;

            font-size: 11px;
        }

        /* =========================
           تصميم الطباعة
        ========================== */

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            html,
            body {
                background: white !important;
            }

            body {
                font-size: 11px;
            }

            .no-print {
                display: none !important;
            }

            .page {
                width: 100%;
                max-width: none;

                margin: 0;
                padding: 0;
            }

            .report-paper {
                padding: 0;

                border: 0;
                border-radius: 0;

                box-shadow: none;
            }

            .report-header {
                padding-bottom: 12px;
            }

            .brand-icon {
                width: 48px;
                height: 48px;

                font-size: 20px;
            }

            .brand-section h1 {
                font-size: 22px;
            }

            .report-title {
                margin: 18px 0;
            }

            .report-title h2 {
                font-size: 21px;
            }

            .statistics {
                margin-bottom: 18px;

                grid-template-columns:
                    repeat(5, 1fr);

                gap: 7px;
            }

            .stat-box {
                padding: 10px;
                border-radius: 7px;
            }

            .stat-box .value {
                font-size: 17px;
            }

            .stat-box .small-value {
                font-size: 13px;
            }

            .report-table {
                font-size: 10px;
            }

            .report-table thead {
                display: table-header-group;
            }

            .report-table tr {
                page-break-inside: avoid;
            }

            .report-table th,
            .report-table td {
                padding: 7px 5px !important;
            }

            .report-footer {
                margin-top: 15px;
            }
        }

        @media (max-width: 900px) {
            .statistics {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .report-header {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        {{-- أدوات اختيار الشهر --}}
        <div class="toolbar no-print">

            <form action="{{ route('properties.report') }}" method="GET" class="filters">

                <div class="filter-group">

                    <label>
                        الشهر
                    </label>

                    <select name="month" class="filter-control">

                        @foreach($monthNames as $number => $name)

                            <option value="{{ $number }}" {{ (int) $month === $number ? 'selected' : '' }}>
                                {{ $name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="filter-group">

                    <label>
                        السنة
                    </label>

                    <select name="year" class="filter-control">

                        @for(
                                $reportYear = now()->year;
                                $reportYear >= now()->year - 5;
                                $reportYear--
                            )

                            <option value="{{ $reportYear }}" {{ (int) $year === $reportYear ? 'selected' : '' }}>
                                {{ $reportYear }}
                            </option>

                        @endfor

                    </select>

                </div>
                <div style="
    display: flex;
    flex-direction: column;
    gap: 8px;
    width: 185px;
">
    <label
        for="city"
        style="
            font-size: 14px;
            font-weight: 700;
            color: #475569;
            text-align: right;
        "
    >
        المحافظة
    </label>

    <select
        id="city"
        name="city"
        style="
            width: 100%;
            height: 50px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: white;
            padding: 0 16px;
            font-size: 16px;
            color: #0f172a;
            outline: none;
        "
    >
        <option value="">
            كل المحافظات
        </option>

        @foreach ($cities as $item)
            <option
                value="{{ $item }}"
                @selected($city === $item)
            >
                {{ $item }}
            </option>
        @endforeach
    </select>
</div>
                <button type="submit" class="filter-button">
                    <i class="fa-solid fa-filter"></i>

                    عرض التقرير
                </button>

            </form>


            <div class="d-flex gap-2">

                <button type="button" onclick="window.print()" class="print-button">
                    <i class="fa-solid fa-print"></i>

                    طباعة / PDF
                </button>

                <a href="{{ route('admin.react.dashboard') }}" class="back-button">
                    <i class="fa-solid fa-arrow-right"></i>

                    لوحة التحكم
                </a>

            </div>

        </div>


        {{-- ورقة التقرير --}}
        <main class="report-paper">

            {{-- رأس التقرير --}}
            <header class="report-header">

                <div class="brand-section">

                    <div class="brand-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <div>

                        <h1>
                            نظام إدارة العقارات
                        </h1>

                        <p>
                            التقرير الشهري للعقارات
                        </p>

                    </div>

                </div>


                <div class="report-period">

                    <small>
                        فترة التقرير
                    </small>

                    <strong>
                        {{ $selectedMonthName }}
                        {{ $year }}
                    </strong>

                </div>

            </header>


            {{-- عنوان --}}
            <section class="report-title">

                <h2>
                    تقرير العقارات لشهر
                    {{ $selectedMonthName }}
                </h2>

                <p>
                    جميع العقارات المضافة خلال
                    {{ $selectedMonthName }}
                    {{ $year }}
                </p>

            </section>


            {{-- الملخص --}}
            <section class="statistics">

                <div class="stat-box">

                    <div class="label">
                        إجمالي العقارات
                    </div>

                    <div class="value">
                        {{ $totalProperties }}
                    </div>

                </div>


                <div class="stat-box">

                    <div class="label">
                        للبيع
                    </div>

                    <div class="value">
                        {{ $salesCount }}
                    </div>

                </div>


                <div class="stat-box">

                    <div class="label">
                        للإيجار
                    </div>

                    <div class="value">
                        {{ $rentalsCount }}
                    </div>

                </div>


                <div class="stat-box">

                    <div class="label">
                        العقارات المقبولة
                    </div>

                    <div class="value">
                        {{ $approvedCount }}
                    </div>

                </div>


                <div class="stat-box">

                    <div class="label">
                        إجمالي القيمة
                    </div>

                    <div class="value small-value">
                        {{ number_format($totalValue) }}
                        ل.س
                    </div>

                </div>

            </section>


            {{-- الجدول --}}
            <section>

                <div class="table-title">

                    <h3>
                        تفاصيل العقارات
                    </h3>

                    <span>
                        عدد السجلات:
                        {{ $totalProperties }}
                    </span>

                </div>


                <table class="report-table">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                العقار
                            </th>

                            <th>
                                العنوان
                            </th>

                            <th>
                                المدينة
                            </th>

                            <th>
                                الحالة
                            </th>

                            <th>
                                السعر
                            </th>

                            <th>
                                المالك
                            </th>


                            <th>
                                تاريخ الإضافة
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($reportData as $property)

                                                <tr>

                                                    <td>
                                                        {{ $property->id }}
                                                    </td>


                                                    <td>
                                                        <strong>
                                                            {{ $property->type }}
                                                        </strong>
                                                    </td>


                                                    <td class="property-address">

                                                        {{ \Illuminate\Support\Str::limit(
                                $property->address,
                                45
                            ) }}

                                                    </td>


                                                    <td>
                                                        {{ $property->city }}
                                                    </td>

<td>
    @if ($property->status === 'مباع')
        <span class="text-success fw-bold">
            مباع
        </span>
    @elseif ($property->status === 'مؤجر')
        <span class="text-primary fw-bold">
            تم التأجير
        </span>
    @else
        <span class="text-muted">
            {{ $property->status ?? 'متاح' }}
        </span>
    @endif
</td>

                                                    <td class="price">

                                                        {{ number_format($property->price) }}

                                                        {{ $property->currency ?? 'ل.س' }}

                                                    </td>


                                                    <td>

                                                        {{ $property->user?->name ?? 'غير محدد' }}

                                                    </td>




                                                    <td>

                                                        {{ optional(
                                $property->created_at
                            )->format('Y-m-d') }}

                                                    </td>

                                                </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="empty-report">

                                    <i class="fa-solid fa-folder-open fa-2x mb-3 d-block"></i>

                                    لا توجد عقارات مضافة خلال
                                    شهر {{ $selectedMonthName }}
                                    {{ $year }}.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </section>


            {{-- تذييل الطباعة --}}
            <footer class="report-footer">

                <div>
                    نظام إدارة العقارات
                </div>

                <div>
                    تم إنشاء التقرير بتاريخ:
                    {{ now()->format('Y-m-d') }}
                </div>

                <div>
                    تقرير
                    {{ $selectedMonthName }}
                    {{ $year }}
                </div>

            </footer>

        </main>

    </div>

</body>

</html>