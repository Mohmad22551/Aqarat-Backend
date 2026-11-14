import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    Building2,
    CheckCircle2,
    Clock3,
    FileQuestion,
    FileText,
    ReceiptText,
    WalletCards,
    XCircle,
} from 'lucide-react';

import Navbar from '../../Components/Navbar';

const contractStatuses = {
    active: {
        label: 'نشط',
        classes: 'bg-emerald-100 text-emerald-700',
    },
    completed: {
        label: 'مكتمل',
        classes: 'bg-blue-100 text-blue-700',
    },
 
    pending: {
        label: 'قيد الانتظار',
        classes: 'bg-amber-100 text-amber-700',
    },
};

const invoiceStatuses = {
    paid: {
        label: 'مدفوعة',
        classes: 'bg-emerald-100 text-emerald-700',
    },
    unpaid: {
        label: 'غير مدفوعة',
        classes: 'bg-amber-100 text-amber-700',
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
        month: 'short',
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

function StatisticCard({
    title,
    value,
    description,
    href,
    icon: Icon,
    iconClasses,
}) {
    return (
        <Link
            href={href}
            className="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md"
        >
            <div className="flex items-start justify-between gap-4">
                <div
                    className={`flex h-12 w-12 items-center justify-center rounded-2xl ${iconClasses}`}
                >
                    <Icon className="h-6 w-6" />
                </div>

                <ArrowLeft className="h-5 w-5 text-slate-300 transition group-hover:-translate-x-1 group-hover:text-indigo-600" />
            </div>

            <p className="mt-5 text-sm font-semibold text-slate-500">
                {title}
            </p>

            <p className="mt-2 text-3xl font-black text-slate-900">
                {value}
            </p>

            <p className="mt-3 text-sm leading-6 text-slate-500">
                {description}
            </p>
        </Link>
    );
}

function SectionHeader({
    title,
    description,
    href,
    linkLabel,
}) {
    return (
        <div className="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 className="text-xl font-black text-slate-900">
                    {title}
                </h2>

                <p className="mt-1 text-sm text-slate-500">
                    {description}
                </p>
            </div>

            <Link
                href={href}
                className="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 transition hover:text-indigo-800"
            >
                {linkLabel}

                <ArrowLeft className="h-4 w-4" />
            </Link>
        </div>
    );
}

export default function User({
    statistics = {},
    recentContracts = [],
    recentInvoices = [],
    auth = {},
}) {
    const propertyStatistics = statistics?.properties ?? {};
    const inquiryStatistics = statistics?.inquiries ?? {};
    const contractStatistics = statistics?.contracts ?? {};
    const invoiceStatistics = statistics?.invoices ?? {};

    const cards = [
        {
            title: 'العقارات المتاحة',
            value: propertyStatistics?.available ?? 0,
            description: 'العقارات الموافق عليها والمتاحة حاليًا.',
            href: '/react-properties',
            icon: Building2,
            iconClasses: 'bg-indigo-100 text-indigo-600',
        },
        {
            title: 'طلبات الاهتمام',
            value: inquiryStatistics?.total ?? 0,
            description: `جديد: ${inquiryStatistics?.new ?? 0} — مقبول: ${
                inquiryStatistics?.accepted ?? 0
            }`,
            href: '/user/react-inquiries',
            icon: FileQuestion,
            iconClasses: 'bg-violet-100 text-violet-600',
        },
        {
            title: 'عقودي',
            value: contractStatistics?.total ?? 0,
            description: `نشطة: ${contractStatistics?.active ?? 0} — مكتملة: ${
                contractStatistics?.completed ?? 0
            }`,
            href: '/user/react-contracts',
            icon: FileText,
            iconClasses: 'bg-emerald-100 text-emerald-600',
        },
        {
            title: 'فواتيري',
            value: invoiceStatistics?.total ?? 0,
            description: `مدفوعة: ${invoiceStatistics?.paid ?? 0} — غير مدفوعة: ${
                invoiceStatistics?.unpaid ?? 0
            }`,
            href: '/user/react-invoices',
            icon: ReceiptText,
            iconClasses: 'bg-amber-100 text-amber-600',
        },
    ];

    return (
        <>
            <Head title="لوحة المستخدم" />

            <Navbar user={auth?.user} />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                    <header className="overflow-hidden rounded-3xl bg-gradient-to-l from-indigo-700 via-indigo-600 to-violet-600 p-7 text-white shadow-lg sm:p-9">
                        <div className="flex flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p className="text-sm font-bold text-indigo-100">
                                    لوحة التحكم
                                </p>

                                <h1 className="mt-2 text-3xl font-black sm:text-4xl">
                                    أهلاً {auth?.user?.name ?? 'بك'}
                                </h1>

                                <p className="mt-3 max-w-2xl leading-7 text-indigo-100">
                                    تابع عقودك وفواتيرك وطلبات الاهتمام
                                    من مكان واحد.
                                </p>
                            </div>

                            <div className="grid grid-cols-2 gap-3">
                                <Link
                                    href="/react-properties"
                                    className="rounded-2xl bg-white px-5 py-3 text-center text-sm font-bold text-indigo-700 transition hover:bg-indigo-50"
                                >
                                    تصفح العقارات
                                </Link>

                                <Link
                                    href="/user/react-invoices"
                                    className="rounded-2xl border border-white/30 bg-white/10 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/20"
                                >
                                    عرض الفواتير
                                </Link>
                            </div>
                        </div>
                    </header>

                    <section className="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        {cards.map((card) => (
                            <StatisticCard
                                key={card.title}
                                {...card}
                            />
                        ))}
                    </section>

                    <section className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div className="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <div className="flex items-center gap-3">
                                <CheckCircle2 className="h-6 w-6 text-emerald-600" />

                                <p className="font-bold text-emerald-800">
                                    المبلغ المدفوع
                                </p>
                            </div>

                            <p className="mt-4 text-3xl font-black text-emerald-900">
                                {formatAmount(
                                    invoiceStatistics?.paid_amount
                                )}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                            <div className="flex items-center gap-3">
                                <Clock3 className="h-6 w-6 text-amber-600" />

                                <p className="font-bold text-amber-800">
                                    المبلغ غير المدفوع
                                </p>
                            </div>

                            <p className="mt-4 text-3xl font-black text-amber-900">
                                {formatAmount(
                                    invoiceStatistics?.unpaid_amount
                                )}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div className="flex items-center gap-3">
                                <WalletCards className="h-6 w-6 text-indigo-600" />

                                <p className="font-bold text-slate-700">
                                    إجمالي قيمة الفواتير
                                </p>
                            </div>

                            <p className="mt-4 text-3xl font-black text-slate-900">
                                {formatAmount(
                                    invoiceStatistics?.total_amount
                                )}
                            </p>
                        </div>
                    </section>

                    <div className="grid gap-8 xl:grid-cols-2">
                        <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <SectionHeader
                                title="آخر العقود"
                                description="أحدث العقود المرتبطة بحسابك."
                                href="/user/react-contracts"
                                linkLabel="عرض جميع العقود"
                            />

                            {recentContracts.length === 0 ? (
                                <div className="py-12 text-center">
                                    <FileText className="mx-auto h-10 w-10 text-slate-300" />

                                    <p className="mt-3 font-semibold text-slate-500">
                                        لا توجد عقود حتى الآن
                                    </p>
                                </div>
                            ) : (
                                <div className="mt-5 space-y-3">
                                    {recentContracts.map((contract) => {
                                        const status =
                                            contractStatuses[
                                                contract?.status
                                            ] ?? {
                                                label:
                                                    contract?.status ??
                                                    'غير محدد',
                                                classes:
                                                    'bg-slate-100 text-slate-700',
                                            };

                                        const property =
                                            contract?.property ?? {};

                                        return (
                                            <Link
                                                key={contract.id}
                                                href={`/user/react-contracts/${contract.id}`}
                                                className="flex flex-col gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/40 sm:flex-row sm:items-center sm:justify-between"
                                            >
                                                <div>
                                                    <p className="font-black text-slate-900">
                                                        العقد #{contract.id}
                                                    </p>

                                                    <p className="mt-1 text-sm text-slate-500">
                                                        {property?.type ??
                                                            'عقار غير محدد'}
                                                        {property?.city
                                                            ? ` — ${property.city}`
                                                            : ''}
                                                    </p>

                                                    <p className="mt-1 text-xs text-slate-400">
                                                        {formatDate(
                                                            contract.created_at
                                                        )}
                                                    </p>
                                                </div>

                                                <span
                                                    className={`w-fit rounded-full px-3 py-1.5 text-xs font-bold ${status.classes}`}
                                                >
                                                    {status.label}
                                                </span>
                                            </Link>
                                        );
                                    })}
                                </div>
                            )}
                        </section>

                        <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <SectionHeader
                                title="آخر الفواتير"
                                description="أحدث الفواتير الخاصة بعقودك."
                                href="/user/react-invoices"
                                linkLabel="عرض جميع الفواتير"
                            />

                            {recentInvoices.length === 0 ? (
                                <div className="py-12 text-center">
                                    <ReceiptText className="mx-auto h-10 w-10 text-slate-300" />

                                    <p className="mt-3 font-semibold text-slate-500">
                                        لا توجد فواتير حتى الآن
                                    </p>
                                </div>
                            ) : (
                                <div className="mt-5 space-y-3">
                                    {recentInvoices.map((invoice) => {
                                        const status =
                                            invoiceStatuses[
                                                invoice?.status
                                            ] ?? {
                                                label:
                                                    invoice?.status ??
                                                    'غير محددة',
                                                classes:
                                                    'bg-slate-100 text-slate-700',
                                            };

                                        const property =
                                            invoice?.contract
                                                ?.property ?? {};

                                        return (
                                            <Link
                                                key={invoice.id}
                                                href={`/user/react-invoices/${invoice.id}`}
                                                className="flex flex-col gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4 transition hover:border-indigo-200 hover:bg-indigo-50/40 sm:flex-row sm:items-center sm:justify-between"
                                            >
                                                <div>
                                                    <p className="font-black text-slate-900">
                                                        الفاتورة #{invoice.id}
                                                    </p>

                                                    <p className="mt-1 text-sm font-bold text-slate-700">
                                                        {formatAmount(
                                                            invoice.amount,
                                                            property?.currency
                                                        )}
                                                    </p>

                                                    <p className="mt-1 text-xs text-slate-400">
                                                        العقد #
                                                        {invoice?.contract
                                                            ?.id ??
                                                            invoice.contract_id}
                                                    </p>
                                                </div>

                                                <span
                                                    className={`w-fit rounded-full px-3 py-1.5 text-xs font-bold ${status.classes}`}
                                                >
                                                    {status.label}
                                                </span>
                                            </Link>
                                        );
                                    })}
                                </div>
                            )}
                        </section>
                    </div>

                    <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 className="text-xl font-black text-slate-900">
                            ملخص الطلبات
                        </h2>

                        <div className="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div className="rounded-2xl bg-blue-50 p-4">
                                <p className="text-sm font-bold text-blue-700">
                                    طلبات جديدة
                                </p>

                                <p className="mt-2 text-2xl font-black text-blue-900">
                                    {inquiryStatistics?.new ?? 0}
                                </p>
                            </div>

                            <div className="rounded-2xl bg-emerald-50 p-4">
                                <p className="text-sm font-bold text-emerald-700">
                                    طلبات مقبولة
                                </p>

                                <p className="mt-2 text-2xl font-black text-emerald-900">
                                    {inquiryStatistics?.accepted ?? 0}
                                </p>
                            </div>

                            <div className="rounded-2xl bg-violet-50 p-4">
                                <p className="text-sm font-bold text-violet-700">
                                    محولة إلى عقد
                                </p>

                                <p className="mt-2 text-2xl font-black text-violet-900">
                                    {inquiryStatistics?.converted ?? 0}
                                </p>
                            </div>

                            <div className="rounded-2xl bg-red-50 p-4">
                                <div className="flex items-center gap-2">
                                    <XCircle className="h-4 w-4 text-red-600" />

                                    <p className="text-sm font-bold text-red-700">
                                        طلبات مرفوضة
                                    </p>
                                </div>

                                <p className="mt-2 text-2xl font-black text-red-900">
                                    {inquiryStatistics?.rejected ?? 0}
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}