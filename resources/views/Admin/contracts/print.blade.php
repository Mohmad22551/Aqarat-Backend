<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>طباعة العقد رقم {{ $contract->id }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Tahoma, Arial, sans-serif;
            margin: 0;
            background: #f5f5f5;
            color: #222;
            line-height: 1.8;
        }

        .actions {
            width: 210mm;
            margin: 20px auto 10px;
            display: flex;
            gap: 10px;
            justify-content: flex-start;
        }

        .btn {
            border: 0;
            border-radius: 6px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
        }

        .btn-print {
            background: #0d6efd;
            color: white;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .contract-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 30px;
            padding: 18mm;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.12);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            color: #555;
        }

        .contract-number {
            margin-top: 12px;
            font-weight: bold;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 19px;
            font-weight: bold;
            padding-bottom: 7px;
            margin-bottom: 12px;
            border-bottom: 1px solid #bbb;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 25px;
        }

        .detail-item {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px 12px;
        }

        .detail-label {
            display: block;
            color: #666;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .detail-value {
            font-weight: bold;
        }

        .text-box {
            min-height: 90px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            white-space: pre-line;
        }

        .signatures {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 70px;
            margin-top: 70px;
        }

        .signature {
            text-align: center;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #222;
            padding-top: 8px;
        }

        .footer {
            margin-top: 50px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #777;
            font-size: 12px;
        }

        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: white;
            }

            .actions {
                display: none;
            }

            .contract-page {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 18mm;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

    <div class="actions">
        <button type="button"
                class="btn btn-print"
                onclick="window.print()">
            طباعة العقد
        </button>

        <a href="{{ route('admin.contracts.show', $contract) }}"
           class="btn btn-back">
            رجوع
        </a>
    </div>

    @php
        $statusLabels = [
            'draft' => 'مسودة',
            'active' => 'نشط',
            'completed' => 'مكتمل',
            'expired' => 'منتهي',
            'cancelled' => 'ملغي',
        ];

        $status = $contract->status ?? 'draft';
    @endphp

    <main class="contract-page">

        <header class="header">
            <h1>عقد عقاري</h1>

            <p>عقارات برو لإدارة العقارات</p>

            <div class="contract-number">
                رقم العقد:
                {{ $contract->contract_number ?? '#' . $contract->id }}
            </div>
        </header>

        <section class="section">
            <div class="section-title">بيانات العقد</div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">حالة العقد</span>

                    <span class="detail-value">
                        {{ $statusLabels[$status] ?? $status }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">تاريخ تحرير العقد</span>

                    <span class="detail-value">
                        {{ $contract->created_at?->format('Y-m-d') ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">تاريخ البداية</span>

                    <span class="detail-value">
                        {{ $contract->start_date?->format('Y-m-d') ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">تاريخ الانتهاء</span>

                    <span class="detail-value">
                        {{ $contract->end_date?->format('Y-m-d') ?? 'غير محدد' }}
                    </span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-title">بيانات العقار</div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">عنوان العقار</span>

                    <span class="detail-value">
                        {{ $contract->property->address ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">نوع العقار</span>

                    <span class="detail-value">
                        {{ $contract->property->type ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">المدينة</span>

                    <span class="detail-value">
                        {{ $contract->property->city ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">حالة العقار</span>

                    <span class="detail-value">
                        {{ $contract->property->status ?? 'غير محدد' }}
                    </span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-title">بيانات العميل</div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">اسم العميل</span>

                    <span class="detail-value">
                        {{ $contract->user->name ?? 'غير محدد' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">البريد الإلكتروني</span>

                    <span class="detail-value">
                        {{ $contract->user->email ?? 'غير محدد' }}
                    </span>
                </div>

                @if(!empty($contract->user->phone))
                    <div class="detail-item">
                        <span class="detail-label">رقم الهاتف</span>

                        <span class="detail-value">
                            {{ $contract->user->phone }}
                        </span>
                    </div>
                @endif
            </div>
        </section>

        <section class="section">
            <div class="section-title">تفاصيل الإيجار</div>

            <div class="text-box">
                {{ $contract->rental_details ?: 'لا توجد تفاصيل إيجار مضافة.' }}
            </div>
        </section>

        <section class="section">
            <div class="section-title">الشروط المالية</div>

            <div class="text-box">
                {{ $contract->financial_terms ?: 'لا توجد شروط مالية مضافة.' }}
            </div>
        </section>

        <section class="signatures">
            <div class="signature">
                <strong>الطرف الأول</strong>

                <div class="signature-line">
                    الاسم والتوقيع
                </div>
            </div>

            <div class="signature">
                <strong>الطرف الثاني</strong>

                <div class="signature-line">
                    الاسم والتوقيع
                </div>
            </div>
        </section>

        <footer class="footer">
            تم إنشاء هذا العقد من خلال نظام عقارات برو
        </footer>

    </main>

</body>
</html>