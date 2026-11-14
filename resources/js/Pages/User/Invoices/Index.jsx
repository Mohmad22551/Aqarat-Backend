import {
    Head,
    Link,
} from '@inertiajs/react';

import {
    ArrowLeft,
    Building2,
    CalendarDays,
    CircleDollarSign,
    FileText,
    ReceiptText,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const invoiceStatuses = {
    unpaid: {
        label: 'غير مدفوعة',
        classes:
            'bg-amber-100 text-amber-700 ring-amber-600/20',
    },

    paid: {
        label: 'مدفوعة',
        classes:
            'bg-emerald-100 text-emerald-700 ring-emerald-600/20',
    },

    cancelled: {
        label: 'ملغاة',
        classes:
            'bg-red-100 text-red-700 ring-red-600/20',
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

function formatAmount(value, currency = '') {
    const number = Number(value ?? 0);

    const formatted = new Intl.NumberFormat('ar-SY', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    }).format(
        Number.isNaN(number)
            ? 0
            : number
    );

    return `${formatted} ${currency}`.trim();
}

function InvoiceInfo({
    icon: Icon,
    label,
    value,
}) {
    return (
        <div className="rounded-xl bg-slate-50 p-4">
            <div className="flex items-center gap-2 text-sm font-medium text-slate-500">
                <Icon className="h-4 w-4" />

                {label}
            </div>

            <p className="mt-2 break-words text-sm font-bold text-slate-900">
                {value}
            </p>
        </div>
    );
}

function InvoiceCard({ invoice }) {
    const contract =
        invoice?.contract ?? {};

    const property =
        contract?.property ?? {};

    const status =
        invoiceStatuses[invoice?.status] ?? {
            label:
                invoice?.status ??
                'غير محددة',

            classes:
                'bg-slate-100 text-slate-700 ring-slate-600/20',
        };

    const propertyName =
        property?.title ??
        property?.name ??
        property?.type ??
        'العقار غير متوفر';

    return (
        <article className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div className="border-b border-slate-100 p-5">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div className="flex items-start gap-3">
                        <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                            <ReceiptText className="h-6 w-6" />
                        </div>

                        <div>
                            <h2 className="text-lg font-bold text-slate-900">
                                الفاتورة #{invoice.id}
                            </h2>

                            <p className="mt-1 text-sm text-slate-500">
                                العقد #{contract?.id ?? invoice.contract_id}
                            </p>
                        </div>
                    </div>

                    <span
                        className={`inline-flex w-fit rounded-full px-3 py-1.5 text-sm font-bold ring-1 ring-inset ${status.classes}`}
                    >
                        {status.label}
                    </span>
                </div>
            </div>

            <div className="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4">
                <InvoiceInfo
                    icon={CircleDollarSign}
                    label="قيمة الفاتورة"
                    value={formatAmount(
                        invoice.amount,
                        property?.currency
                    )}
                />

                <InvoiceInfo
                    icon={Building2}
                    label="العقار"
                    value={propertyName}
                />

                <InvoiceInfo
                    icon={FileText}
                    label="رقم العقد"
                    value={`#${contract?.id ?? invoice.contract_id ?? '—'}`}
                />

                <InvoiceInfo
                    icon={CalendarDays}
                    label="تاريخ الدفع"
                    value={
                        invoice.status === 'paid'
                            ? formatDate(invoice.payment_date)
                            : 'لم يتم الدفع'
                    }
                />
            </div>

            <div className="flex flex-col gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p className="text-sm text-slate-500">
                    تاريخ إنشاء الفاتورة:{' '}

                    <span className="font-semibold text-slate-700">
                        {formatDate(invoice.created_at)}
                    </span>
                </p>

                <Link
                    href={`/user/react-invoices/${invoice.id}`}
                    className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    عرض تفاصيل الفاتورة

                    <ArrowLeft className="h-4 w-4" />
                </Link>
            </div>
        </article>
    );
}

function EmptyInvoices() {
    return (
        <div className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                <ReceiptText className="h-8 w-8" />
            </div>

            <h2 className="mt-5 text-xl font-bold text-slate-900">
                لا توجد فواتير
            </h2>

            <p className="mx-auto mt-2 max-w-md text-slate-500">
                لم تتم إضافة أي فواتير مرتبطة بعقودك حتى الآن.
            </p>

            <Link
                href="/user/react-contracts"
                className="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white transition hover:bg-indigo-700"
            >
                عرض عقودي
            </Link>
        </div>
    );
}

function Pagination({ links = [] }) {
    if (links.length <= 3) {
        return null;
    }

    return (
        <nav className="flex flex-wrap items-center justify-center gap-2">
            {links.map((link, index) => {
                const label = String(
                    link.label ?? ''
                )
                    .replace('&laquo;', 'السابق')
                    .replace('&raquo;', 'التالي');

                if (!link.url) {
                    return (
                        <span
                            key={index}
                            className="cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-400"
                            dangerouslySetInnerHTML={{
                                __html: label,
                            }}
                        />
                    );
                }

                return (
                    <Link
                        key={index}
                        href={link.url}
                        preserveScroll
                        className={`rounded-lg border px-3 py-2 text-sm font-semibold transition ${
                            link.active
                                ? 'border-indigo-600 bg-indigo-600 text-white'
                                : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100'
                        }`}
                        dangerouslySetInnerHTML={{
                            __html: label,
                        }}
                    />
                );
            })}
        </nav>
    );
}

export default function Index({
    invoices,
}) {
    const invoiceList =
        invoices?.data ?? [];

    const paidCount =
        invoiceList.filter(
            (invoice) =>
                invoice.status === 'paid'
        ).length;

    const unpaidCount =
        invoiceList.filter(
            (invoice) =>
                invoice.status === 'unpaid'
        ).length;

    return (
        <>
            <Head title="فواتيري" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">
                    <header className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p className="text-sm font-semibold text-indigo-600">
                                    حساب المستخدم
                                </p>

                                <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                    فواتيري
                                </h1>

                                <p className="mt-2 text-slate-500">
                                    يمكنك مشاهدة الفواتير المرتبطة
                                    بعقودك وحالة كل فاتورة.
                                </p>
                            </div>

                            <Link
                                href="/user/react-contracts"
                                className="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                عرض عقودي
                            </Link>
                        </div>
                    </header>

                    <section className="grid gap-4 sm:grid-cols-3">
                        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <p className="text-sm font-medium text-slate-500">
                                إجمالي الفواتير
                            </p>

                            <p className="mt-2 text-3xl font-bold text-slate-900">
                                {invoices?.total ?? 0}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <p className="text-sm font-medium text-emerald-700">
                                مدفوعة في الصفحة
                            </p>

                            <p className="mt-2 text-3xl font-bold text-emerald-900">
                                {paidCount}
                            </p>
                        </div>

                        <div className="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                            <p className="text-sm font-medium text-amber-700">
                                غير مدفوعة في الصفحة
                            </p>

                            <p className="mt-2 text-3xl font-bold text-amber-900">
                                {unpaidCount}
                            </p>
                        </div>
                    </section>

                    {invoiceList.length === 0 ? (
                        <EmptyInvoices />
                    ) : (
                        <>
                            <div className="space-y-5">
                                {invoiceList.map(
                                    (invoice) => (
                                        <InvoiceCard
                                            key={invoice.id}
                                            invoice={invoice}
                                        />
                                    )
                                )}
                            </div>

                            <Pagination
                                links={
                                    invoices?.links ?? []
                                }
                            />
                        </>
                    )}
                </div>
            </main>
        </>
    );
}