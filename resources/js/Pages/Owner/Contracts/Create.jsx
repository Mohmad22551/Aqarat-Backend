import { Head, Link, useForm } from '@inertiajs/react';
import {
    ArrowRight,
    Building2,
    CalendarDays,
    FileText,
    Send,
    User,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Create({
    auth,
    inquiries = [],
    selectedInquiryId = null,
}) {
    const initialInquiryId =
        selectedInquiryId ??
        inquiries?.[0]?.id ??
        '';

    const {
        data,
        setData,
        post,
        processing,
        errors,
    } = useForm({
        inquiry_id: initialInquiryId,
        rental_details: '',
        financial_terms: '',
        start_date: '',
        end_date: '',
    });

    const selectedInquiry = inquiries.find(
        (item) =>
            Number(item.id) ===
            Number(data.inquiry_id)
    );

    const isRent =
        selectedInquiry?.property_purpose === 'rent';

    const submit = (event) => {
        event.preventDefault();

        post('/owner/react-contracts');
    };

    return (
        <>
            <Head title="إنشاء مسودة عقد" />

            <Navbar user={auth?.user} />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h1 className="text-3xl font-bold text-slate-900">
                                إنشاء مسودة عقد
                            </h1>

                            <p className="mt-2 text-slate-500">
                                أنشئ العقد من طلب اهتمام مقبول ثم أرسله للإدارة للمراجعة.
                            </p>
                        </div>

                        <Link
                            href="/owner/react-contracts"
                            className="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight size={18} />
                            العودة للعقود
                        </Link>
                    </div>

                    {inquiries.length === 0 ? (
                        <div className="rounded-2xl border border-amber-200 bg-amber-50 p-8 text-center">
                            <FileText className="mx-auto h-12 w-12 text-amber-500" />

                            <h2 className="mt-4 text-lg font-bold text-amber-900">
                                لا توجد طلبات اهتمام مقبولة
                            </h2>

                            <p className="mt-2 text-sm text-amber-700">
                                يجب قبول طلب اهتمام أولاً حتى تتمكن من إنشاء عقد.
                            </p>

                            <Link
                                href="/react-inquiries"
                                className="mt-5 inline-flex rounded-xl bg-amber-600 px-5 py-2.5 font-semibold text-white"
                            >
                                عرض طلبات الاهتمام
                            </Link>
                        </div>
                    ) : (
                        <form
                            onSubmit={submit}
                            className="space-y-6"
                        >
                            {/* اختيار طلب الاهتمام */}
                            <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="mb-5 flex items-center gap-3">
                                    <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                                        <User size={22} />
                                    </div>

                                    <div>
                                        <h2 className="font-bold text-slate-900">
                                            طلب الاهتمام والعميل
                                        </h2>

                                        <p className="text-sm text-slate-500">
                                            اختر الطلب الذي سيتم إنشاء العقد بناءً عليه.
                                        </p>
                                    </div>
                                </div>

                                <label className="mb-2 block text-sm font-bold text-slate-700">
                                    طلب الاهتمام
                                </label>

                                <select
                                    value={data.inquiry_id}
                                    onChange={(e) => {
                                        setData({
                                            ...data,
                                            inquiry_id: e.target.value,
                                            end_date: '',
                                        });
                                    }}
                                    className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                >
                                    <option value="">
                                        اختر طلب الاهتمام
                                    </option>

                                    {inquiries.map((inquiry) => (
                                        <option
                                            key={inquiry.id}
                                            value={inquiry.id}
                                        >
                                            طلب #{inquiry.id} -{' '}
                                            {inquiry.customer_name} -{' '}
                                            {inquiry.property_type}
                                        </option>
                                    ))}
                                </select>

                                {errors.inquiry_id && (
                                    <p className="mt-2 text-sm font-medium text-red-600">
                                        {errors.inquiry_id}
                                    </p>
                                )}
                            </section>

                            {selectedInquiry && (
                                <>
                                    {/* بيانات العقار والعميل */}
                                    <section className="grid gap-5 md:grid-cols-2">
                                        <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                            <div className="mb-4 flex items-center gap-2">
                                                <Building2 className="text-indigo-600" />
                                                <h2 className="font-bold text-slate-900">
                                                    بيانات العقار
                                                </h2>
                                            </div>

                                            <div className="space-y-3 text-sm">
                                                <Info
                                                    label="نوع العقار"
                                                    value={
                                                        selectedInquiry.property_type
                                                    }
                                                />

                                                <Info
                                                    label="الموقع"
                                                    value={[
                                                        selectedInquiry.property_city,
                                                        selectedInquiry.property_address,
                                                    ]
                                                        .filter(Boolean)
                                                        .join(' - ')}
                                                />

                                                <Info
                                                    label="نوع العملية"
                                                    value={
                                                        isRent
                                                            ? 'إيجار'
                                                            : 'بيع'
                                                    }
                                                />

                                                <Info
                                                    label="السعر المعلن"
                                                    value={
                                                        selectedInquiry.property_price
                                                            ? `${selectedInquiry.property_price} ${selectedInquiry.property_currency ?? ''}`
                                                            : 'غير محدد'
                                                    }
                                                />
                                            </div>
                                        </div>

                                        <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                            <div className="mb-4 flex items-center gap-2">
                                                <User className="text-indigo-600" />
                                                <h2 className="font-bold text-slate-900">
                                                    بيانات العميل
                                                </h2>
                                            </div>

                                            <div className="space-y-3 text-sm">
                                                <Info
                                                    label="الاسم"
                                                    value={
                                                        selectedInquiry.customer_name
                                                    }
                                                />

                                                <Info
                                                    label="البريد الإلكتروني"
                                                    value={
                                                        selectedInquiry.customer_email
                                                    }
                                                />
                                            </div>
                                        </div>
                                    </section>

                                    {/* التواريخ */}
                                    <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                        <div className="mb-5 flex items-center gap-3">
                                            <CalendarDays className="text-indigo-600" />

                                            <h2 className="font-bold text-slate-900">
                                                مدة العقد
                                            </h2>
                                        </div>

                                        <div className="grid gap-5 md:grid-cols-2">
                                            <div>
                                                <label className="mb-2 block text-sm font-bold text-slate-700">
                                                    تاريخ البداية
                                                </label>

                                                <input
                                                    type="date"
                                                    value={data.start_date}
                                                    onChange={(e) =>
                                                        setData(
                                                            'start_date',
                                                            e.target.value
                                                        )
                                                    }
                                                    className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                                />

                                                {errors.start_date && (
                                                    <p className="mt-2 text-sm text-red-600">
                                                        {errors.start_date}
                                                    </p>
                                                )}
                                            </div>

                                            {isRent && (
                                                <div>
                                                    <label className="mb-2 block text-sm font-bold text-slate-700">
                                                        تاريخ النهاية
                                                    </label>

                                                    <input
                                                        type="date"
                                                        value={data.end_date}
                                                        onChange={(e) =>
                                                            setData(
                                                                'end_date',
                                                                e.target.value
                                                            )
                                                        }
                                                        className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                                    />

                                                    {errors.end_date && (
                                                        <p className="mt-2 text-sm text-red-600">
                                                            {errors.end_date}
                                                        </p>
                                                    )}
                                                </div>
                                            )}
                                        </div>

                                        {!isRent && (
                                            <p className="mt-4 rounded-xl bg-blue-50 p-3 text-sm text-blue-700">
                                                عقد البيع لا يحتاج إلى تاريخ انتهاء.
                                            </p>
                                        )}
                                    </section>

                                    {/* التفاصيل */}
                                    <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                                        <h2 className="mb-5 font-bold text-slate-900">
                                            تفاصيل الاتفاق
                                        </h2>

                                        <div className="space-y-5">
                                            <div>
                                                <label className="mb-2 block text-sm font-bold text-slate-700">
                                                    تفاصيل العقد
                                                </label>

                                                <textarea
                                                    rows={5}
                                                    value={
                                                        data.rental_details
                                                    }
                                                    onChange={(e) =>
                                                        setData(
                                                            'rental_details',
                                                            e.target.value
                                                        )
                                                    }
                                                    placeholder="مثال: تفاصيل التسليم، المدة، الالتزامات، شروط الاستخدام..."
                                                    className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                                />

                                                {errors.rental_details && (
                                                    <p className="mt-2 text-sm text-red-600">
                                                        {
                                                            errors.rental_details
                                                        }
                                                    </p>
                                                )}
                                            </div>

                                            <div>
                                                <label className="mb-2 block text-sm font-bold text-slate-700">
                                                    الشروط المالية
                                                </label>

                                                <textarea
                                                    rows={5}
                                                    value={
                                                        data.financial_terms
                                                    }
                                                    onChange={(e) =>
                                                        setData(
                                                            'financial_terms',
                                                            e.target.value
                                                        )
                                                    }
                                                    placeholder="اكتب القيمة المتفق عليها وطريقة الدفع وأي شروط مالية..."
                                                    className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                                />

                                                {errors.financial_terms && (
                                                    <p className="mt-2 text-sm text-red-600">
                                                        {
                                                            errors.financial_terms
                                                        }
                                                    </p>
                                                )}
                                            </div>
                                        </div>
                                    </section>

                                    <div className="flex justify-end">
                                        <button
                                            type="submit"
                                            disabled={processing}
                                            className="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white transition hover:bg-indigo-700 disabled:opacity-60"
                                        >
                                            <FileText size={19} />

                                            {processing
                                                ? 'جاري الحفظ...'
                                                : 'حفظ كمسودة'}
                                        </button>
                                    </div>
                                </>
                            )}
                        </form>
                    )}
                </div>
            </main>
        </>
    );
}

function Info({ label, value }) {
    return (
        <div className="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 last:border-0">
            <span className="text-slate-500">
                {label}
            </span>

            <span className="text-left font-bold text-slate-900">
                {value || 'غير محدد'}
            </span>
        </div>
    );
}