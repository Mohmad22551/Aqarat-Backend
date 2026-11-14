import { Head, Link } from '@inertiajs/react';
import {
    ArrowRight,
    Building2,
    CalendarDays,
    CheckCircle2,
    CircleDollarSign,
    Clock3,
    FileText,
    MapPin,
    ReceiptText,
    XCircle,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const invoiceStatuses = {
    unpaid: {
        label: 'غير مدفوعة',
        classes: 'bg-amber-100 text-amber-700 ring-amber-600/20',
        icon: Clock3,
    },

    paid: {
        label: 'مدفوعة',
        classes: 'bg-emerald-100 text-emerald-700 ring-emerald-600/20',
        icon: CheckCircle2,
    },

    cancelled: {
        label: 'ملغاة',
        classes: 'bg-red-100 text-red-700 ring-red-600/20',
        icon: XCircle,
    },
};
const contractStatuses = {
    active: 'نشط',
    completed: 'مكتمل',
    cancelled: 'ملغى',
    pending: 'قيد الانتظار',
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

function formatAmount(value, currency = '') {
    const number = Number(value ?? 0);

    const formatted = new Intl.NumberFormat('ar-SY', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    }).format(Number.isNaN(number) ? 0 : number);

    return `${formatted} ${currency}`.trim();
}

function InfoCard({ icon: Icon, label, value }) {
    return (
        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div className="flex items-center gap-2 text-sm font-semibold text-slate-500">
                <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <Icon className="h-4 w-4" />
                </span>

                {label}
            </div>

            <p className="mt-4 break-words text-base font-bold text-slate-900">
                {value}
            </p>
        </div>
    );
}

export default function Show({ invoice = {} }) {
    const contract = invoice?.contract ?? {};
    const property = contract?.property ?? {};

    const status = invoiceStatuses[invoice?.status] ?? {
        label: invoice?.status ?? 'غير محددة',
        classes: 'bg-slate-100 text-slate-700 ring-slate-600/20',
        icon: ReceiptText,
    };

    const StatusIcon = status.icon;

    const propertyName =
        property?.title ??
        property?.name ??
        property?.type ??
        'العقار غير متوفر';

    const propertyAddress = [
        property?.city,
        property?.address,
    ]
        .filter(Boolean)
        .join(' - ');

    return (
        <>
            <Head title={`الفاتورة #${invoice?.id ?? ''}`} />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl space-y-7 px-4 sm:px-6 lg:px-8">
                    <div>
                        <Link
                            href="/user/react-invoices"
                            className="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 transition hover:text-indigo-800"
                        >
                            <ArrowRight className="h-4 w-4" />

                            العودة إلى الفواتير
                        </Link>
                    </div>

                    <header className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div className="border-b border-slate-100 bg-gradient-to-l from-indigo-50 via-white to-white p-6 sm:p-8">
                            <div className="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                                <div className="flex items-start gap-4">
                                    <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                                        <ReceiptText className="h-7 w-7" />
                                    </div>

                                    <div>
                                        <p className="text-sm font-bold text-indigo-600">
                                            تفاصيل الفاتورة
                                        </p>

                                        <h1 className="mt-1 text-3xl font-black text-slate-900">
                                            الفاتورة #{invoice?.id ?? '—'}
                                        </h1>

                                        <p className="mt-2 text-sm text-slate-500">
                                            العقد #{contract?.id ?? invoice?.contract_id ?? '—'}
                                        </p>
                                    </div>
                                </div>

                                <span
                                    className={`inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-bold ring-1 ring-inset ${status.classes}`}
                                >
                                    <StatusIcon className="h-4 w-4" />

                                    {status.label}
                                </span>
                            </div>
                        </div>

                        <div className="grid gap-5 p-6 sm:grid-cols-2 lg:grid-cols-4 sm:p-8">
                            <InfoCard
                                icon={CircleDollarSign}
                                label="قيمة الفاتورة"
                                value={formatAmount(
                                    invoice?.amount,
                                    property?.currency
                                )}
                            />

                            <InfoCard
                                icon={CalendarDays}
                                label="تاريخ إنشاء الفاتورة"
                                value={formatDate(invoice?.created_at)}
                            />

                            <InfoCard
                                icon={Clock3}
                                label="تاريخ الاستحقاق"
                                value={formatDate(
                                    invoice?.due_date ??
                                    invoice?.payment_due_date
                                )}
                            />

                            <InfoCard
                                icon={CheckCircle2}
                                label="تاريخ الدفع"
                                value={
                                    invoice?.status === 'paid'
                                        ? formatDate(invoice?.payment_date)
                                        : 'لم يتم الدفع'
                                }
                            />
                        </div>
                    </header>

                    <section className="grid gap-7 lg:grid-cols-2">
                        <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="flex items-center gap-3 border-b border-slate-100 pb-5">
                                <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                    <FileText className="h-5 w-5" />
                                </div>

                                <div>
                                    <h2 className="text-xl font-black text-slate-900">
                                        معلومات العقد
                                    </h2>

                                    <p className="mt-1 text-sm text-slate-500">
                                        العقد المرتبط بهذه الفاتورة
                                    </p>
                                </div>
                            </div>

                            <div className="mt-6 space-y-4">
                                <div className="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span className="text-sm font-semibold text-slate-500">
                                        رقم العقد
                                    </span>

                                    <span className="font-bold text-slate-900">
                                        #{contract?.id ?? invoice?.contract_id ?? '—'}
                                    </span>
                                </div>

                                <div className="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span className="text-sm font-semibold text-slate-500">
                                        حالة العقد
                                    </span>

                                    <span className="font-bold text-slate-900">
                                      {contractStatuses[contract?.status] ??
    contract?.status ??
    'غير محددة'}
                                    </span>
                                </div>

                                <div className="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span className="text-sm font-semibold text-slate-500">
                                        تاريخ بداية العقد
                                    </span>

                                    <span className="font-bold text-slate-900">
                                        {formatDate(contract?.start_date)}
                                    </span>
                                </div>

                                <div className="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span className="text-sm font-semibold text-slate-500">
                                        تاريخ نهاية العقد
                                    </span>

                                    <span className="font-bold text-slate-900">
                                        {formatDate(contract?.end_date)}
                                    </span>
                                </div>
                            </div>

                            {contract?.id && (
                                <Link
                                    href={`/user/react-contracts/${contract.id}`}
                                    className="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-700"
                                >
                                    <FileText className="h-4 w-4" />

                                    عرض تفاصيل العقد
                                </Link>
                            )}
                        </div>

                        <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="flex items-center gap-3 border-b border-slate-100 pb-5">
                                <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                    <Building2 className="h-5 w-5" />
                                </div>

                                <div>
                                    <h2 className="text-xl font-black text-slate-900">
                                        معلومات العقار
                                    </h2>

                                    <p className="mt-1 text-sm text-slate-500">
                                        العقار المرتبط بالعقد
                                    </p>
                                </div>
                            </div>

                            <div className="mt-6 space-y-4">
                                <div className="rounded-2xl bg-slate-50 p-4">
                                    <div className="flex items-center gap-2 text-sm font-semibold text-slate-500">
                                        <Building2 className="h-4 w-4" />

                                        العقار
                                    </div>

                                    <p className="mt-2 font-bold text-slate-900">
                                        {propertyName}
                                    </p>
                                </div>

                                <div className="rounded-2xl bg-slate-50 p-4">
                                    <div className="flex items-center gap-2 text-sm font-semibold text-slate-500">
                                        <MapPin className="h-4 w-4" />

                                        العنوان
                                    </div>

                                    <p className="mt-2 font-bold text-slate-900">
                                        {propertyAddress || 'غير محدد'}
                                    </p>
                                </div>

                                <div className="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span className="text-sm font-semibold text-slate-500">
                                        نوع العقار
                                    </span>

                                    <span className="font-bold text-slate-900">
                                        {property?.type ?? 'غير محدد'}
                                    </span>
                                </div>

                                <div className="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span className="text-sm font-semibold text-slate-500">
                                        غرض العقار
                                    </span>

                                    <span className="font-bold text-slate-900">
                                        {property?.purpose ?? 'غير محدد'}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    {invoice?.notes && (
                        <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h2 className="text-xl font-black text-slate-900">
                                ملاحظات الفاتورة
                            </h2>

                            <p className="mt-4 whitespace-pre-line leading-8 text-slate-600">
                                {invoice.notes}
                            </p>
                        </section>
                    )}
                </div>
            </main>
        </>
    );
}