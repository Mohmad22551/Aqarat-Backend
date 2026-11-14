import { Head, Link } from '@inertiajs/react';

import {
    ArrowRight,
    Building2,
    CalendarDays,
    CircleDollarSign,
    FileText,
    MapPin,
    ReceiptText,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const statusDetails = {
    draft: {
        label: 'مسودة',
        classes: 'bg-slate-100 text-slate-700',
    },

    active: {
        label: 'نشط',
        classes: 'bg-emerald-100 text-emerald-700',
    },

    completed: {
        label: 'مكتمل',
        classes: 'bg-blue-100 text-blue-700',
    },

    expired: {
        label: 'منتهي',
        classes: 'bg-amber-100 text-amber-700',
    },

    cancelled: {
        label: 'ملغى',
        classes: 'bg-red-100 text-red-700',
    },

    pending: {
        label: 'قيد الانتظار',
        classes: 'bg-violet-100 text-violet-700',
    },

    approved: {
        label: 'معتمد',
        classes: 'bg-indigo-100 text-indigo-700',
    },
};

function formatDate(value) {
    if (!value) {
        return 'غير محدد';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    return new Intl.DateTimeFormat('ar-SY', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(date);
}

function InfoRow({ label, value }) {
    return (
        <div className="grid gap-2 border-b border-slate-100 py-4 last:border-b-0 sm:grid-cols-3">
            <dt className="text-sm font-medium text-slate-500">
                {label}
            </dt>

            <dd className="break-words font-semibold text-slate-900 sm:col-span-2">
                {value || 'غير محدد'}
            </dd>
        </div>
    );
}

export default function Show({ contract }) {
    const property = contract?.property ?? {};

    const status =
        statusDetails[contract?.status] ?? {
            label: contract?.status ?? 'غير محدد',
            classes: 'bg-slate-100 text-slate-700',
        };

    const propertyAddress = [
        property?.city,
        property?.address,
    ]
        .filter(Boolean)
        .join(' - ');

    return (
        <>
            <Head title={`العقد #${contract.id}`} />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <header className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                عقودي
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                تفاصيل العقد #{contract.id}
                            </h1>

                            <p className="mt-2 text-slate-500">
                                معلومات العقد والعقار المرتبط به.
                            </p>
                        </div>

                        <Link
                            href="/user/react-contracts"
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى العقود
                        </Link>
                    </header>

                    <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div className="border-b border-slate-200 bg-gradient-to-l from-indigo-50 to-white p-6">
                            <div className="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                                <div className="flex items-center gap-4">
                                    <div className="rounded-2xl bg-indigo-100 p-4 text-indigo-600">
                                        <ReceiptText className="h-8 w-8" />
                                    </div>

                                    <div>
                                        <h2 className="text-2xl font-bold text-slate-900">
                                            العقد #{contract.id}
                                        </h2>

                                        <p className="mt-1 text-slate-500">
                                            {property?.type ??
                                                'العقار غير متوفر'}
                                        </p>
                                    </div>
                                </div>

                                <span
                                    className={`inline-flex w-fit rounded-full px-4 py-2 text-sm font-bold ${status.classes}`}
                                >
                                    {status.label}
                                </span>
                            </div>
                        </div>

                        <div className="grid gap-6 p-6 lg:grid-cols-2">
                            <section>
                                <div className="mb-4 flex items-center gap-3">
                                    <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                                        <FileText className="h-6 w-6" />
                                    </div>

                                    <div>
                                        <h3 className="text-xl font-bold text-slate-900">
                                            بيانات العقد
                                        </h3>

                                        <p className="text-sm text-slate-500">
                                            تفاصيل مدة وشروط العقد.
                                        </p>
                                    </div>
                                </div>

                                <dl>
                                    <InfoRow
                                        label="رقم العقد"
                                        value={`#${contract.id}`}
                                    />

                                    <InfoRow
                                        label="حالة العقد"
                                        value={status.label}
                                    />

                                    <InfoRow
                                        label="تاريخ البداية"
                                        value={formatDate(
                                            contract.start_date
                                        )}
                                    />

                                    <InfoRow
                                        label="تاريخ النهاية"
                                        value={formatDate(
                                            contract.end_date
                                        )}
                                    />

                                    <InfoRow
                                        label="تفاصيل الإيجار"
                                        value={
                                            contract.rental_details ??
                                            'لا توجد تفاصيل'
                                        }
                                    />

                                    <InfoRow
                                        label="الشروط المالية"
                                        value={
                                            contract.financial_terms ??
                                            'لا توجد شروط مالية'
                                        }
                                    />
                                </dl>
                            </section>

                            <section>
                                <div className="mb-4 flex items-center gap-3">
                                    <div className="rounded-xl bg-blue-100 p-3 text-blue-600">
                                        <Building2 className="h-6 w-6" />
                                    </div>

                                    <div>
                                        <h3 className="text-xl font-bold text-slate-900">
                                            بيانات العقار
                                        </h3>

                                        <p className="text-sm text-slate-500">
                                            العقار المرتبط بهذا العقد.
                                        </p>
                                    </div>
                                </div>

                                <dl>
                                    <InfoRow
                                        label="رقم العقار"
                                        value={
                                            property?.id
                                                ? `#${property.id}`
                                                : 'غير محدد'
                                        }
                                    />

                                    <InfoRow
                                        label="نوع العقار"
                                        value={
                                            property?.type ??
                                            'غير محدد'
                                        }
                                    />

                                    <InfoRow
                                        label="نوع العملية"
                                        value={
                                            property?.purpose ===
                                            'rent'
                                                ? 'إيجار'
                                                : property?.purpose ===
                                                    'sale'
                                                  ? 'بيع'
                                                  : property?.purpose ??
                                                    'غير محدد'
                                        }
                                    />

                                    <InfoRow
                                        label="المدينة والعنوان"
                                        value={
                                            propertyAddress ||
                                            'غير محدد'
                                        }
                                    />

                                    <InfoRow
                                        label="حالة العقار"
                                        value={
                                            property?.status ??
                                            'غير محددة'
                                        }
                                    />

                                    <InfoRow
                                        label="العملة"
                                        value={
                                            property?.currency ??
                                            'غير محددة'
                                        }
                                    />
                                </dl>
                            </section>
                        </div>
                    </section>

                    <section className="grid gap-4 sm:grid-cols-3">
                        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <CalendarDays className="h-6 w-6 text-indigo-600" />

                            <p className="mt-4 text-sm text-slate-500">
                                بداية العقد
                            </p>

                            <p className="mt-1 font-bold text-slate-900">
                                {formatDate(contract.start_date)}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <CalendarDays className="h-6 w-6 text-amber-600" />

                            <p className="mt-4 text-sm text-slate-500">
                                نهاية العقد
                            </p>

                            <p className="mt-1 font-bold text-slate-900">
                                {formatDate(contract.end_date)}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <MapPin className="h-6 w-6 text-emerald-600" />

                            <p className="mt-4 text-sm text-slate-500">
                                موقع العقار
                            </p>

                            <p className="mt-1 font-bold text-slate-900">
                                {propertyAddress || 'غير محدد'}
                            </p>
                        </div>
                    </section>

                    <div className="flex flex-wrap gap-3">
                        <Link
                            href="/user/react-contracts"
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى العقود
                        </Link>

                        <Link
                            href="/user/react-invoices"
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white transition hover:bg-indigo-700"
                        >
                            <CircleDollarSign className="h-5 w-5" />

                            عرض فواتيري
                        </Link>
                    </div>
                </div>
            </main>
        </>
    );
}