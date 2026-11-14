import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    ArrowRight,
    Ban,
    Building2,
    CalendarDays,
    CheckCircle2,
    CircleDollarSign,
    Clock3,
    FileText,
    Hash,
    MapPin,
    Pencil,
    ReceiptText,
    RefreshCw,
    UserRound,
} from 'lucide-react';

import { useState } from 'react';

import Navbar from '../../Components/Navbar';

const statusDetails = {
    unpaid: {
        label: 'غير مدفوعة',
        badgeClasses:
            'bg-amber-100 text-amber-700 ring-amber-600/20',
        iconClasses:
            'bg-amber-100 text-amber-600',
        dotClasses:
            'bg-amber-500',
        Icon: Clock3,
    },

    paid: {
        label: 'مدفوعة',
        badgeClasses:
            'bg-emerald-100 text-emerald-700 ring-emerald-600/20',
        iconClasses:
            'bg-emerald-100 text-emerald-600',
        dotClasses:
            'bg-emerald-500',
        Icon: CheckCircle2,
    },

   
};

const contractStatusLabels = {
    draft: 'مسودة',
    active: 'نشط',
    completed: 'مكتمل',
    expired: 'منتهي',
    
    pending: 'قيد الانتظار',
    approved: 'معتمد',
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

function formatDateTime(value) {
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
        hour: '2-digit',
        minute: '2-digit',
    }).format(date);
}

function formatAmount(value, currency) {
    const number = Number(value ?? 0);

    const formattedNumber =
        new Intl.NumberFormat('ar-SY', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2,
        }).format(
            Number.isNaN(number)
                ? 0
                : number
        );

    return `${formattedNumber} ${currency ?? ''}`.trim();
}

function getTodayDate() {
    const now = new Date();

    return new Date(
        now.getTime() -
            now.getTimezoneOffset() * 60000
    )
        .toISOString()
        .slice(0, 10);
}

function Alert({ type, children }) {
    const classes =
        type === 'error'
            ? 'border-red-200 bg-red-50 text-red-700'
            : 'border-emerald-200 bg-emerald-50 text-emerald-700';

    return (
        <div
            className={`rounded-xl border px-5 py-4 font-medium ${classes}`}
        >
            {children}
        </div>
    );
}

function SectionTitle({
    icon: Icon,
    title,
    description,
    iconClasses =
        'bg-indigo-100 text-indigo-600',
}) {
    return (
        <div className="flex items-start gap-3">
            <div
                className={`rounded-xl p-3 ${iconClasses}`}
            >
                <Icon className="h-6 w-6" />
            </div>

            <div>
                <h2 className="text-xl font-bold text-slate-900">
                    {title}
                </h2>

                {description && (
                    <p className="mt-1 text-sm text-slate-500">
                        {description}
                    </p>
                )}
            </div>
        </div>
    );
}

function InfoCard({
    icon: Icon,
    label,
    value,
}) {
    return (
        <div className="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <div className="flex items-start gap-3">
                <div className="rounded-lg bg-white p-2.5 text-slate-500 shadow-sm">
                    <Icon className="h-5 w-5" />
                </div>

                <div className="min-w-0">
                    <p className="text-sm font-medium text-slate-500">
                        {label}
                    </p>

                    <p className="mt-1 break-words font-bold text-slate-900">
                        {value}
                    </p>
                </div>
            </div>
        </div>
    );
}

function DetailsRow({
    label,
    value,
}) {
    return (
        <div className="grid gap-1 border-b border-slate-100 py-4 last:border-b-0 sm:grid-cols-3 sm:gap-4">
            <dt className="text-sm font-medium text-slate-500">
                {label}
            </dt>

            <dd className="break-words text-sm font-semibold text-slate-900 sm:col-span-2">
                {value || 'غير محدد'}
            </dd>
        </div>
    );
}

function StatusTimeline({
    invoice,
}) {
    const isPaid =
        invoice.status === 'paid';

    const isCancelled =
        invoice.status === 'cancelled';

    return (
        <ol className="space-y-6">
            <TimelineItem
                completed
                title="تم إنشاء الفاتورة"
                description={formatDate(
                    invoice.created_at
                )}
            />

            {isCancelled ? (
                <TimelineItem
                    completed
                    danger
                    last
                    title="تم إلغاء الفاتورة"
                    description="الفاتورة لم تعد قابلة للدفع."
                />
            ) : (
                <TimelineItem
                    completed={isPaid}
                    last
                    title={
                        isPaid
                            ? 'تم دفع الفاتورة'
                            : 'بانتظار الدفع'
                    }
                    description={
                        isPaid
                            ? formatDate(
                                  invoice.payment_date
                              )
                            : 'لم يتم تسجيل عملية الدفع بعد.'
                    }
                />
            )}
        </ol>
    );
}

function TimelineItem({
    completed,
    danger = false,
    last = false,
    title,
    description,
}) {
    const dotClasses = danger
        ? 'bg-red-600 ring-red-100'
        : completed
          ? 'bg-emerald-600 ring-emerald-100'
          : 'bg-slate-300 ring-slate-100';

    return (
        <li className="relative flex gap-4">
            {!last && (
                <div className="absolute right-[9px] top-6 h-full w-px bg-slate-200" />
            )}

            <span
                className={`relative mt-1 h-5 w-5 shrink-0 rounded-full ring-4 ${dotClasses}`}
            />

            <div>
                <p className="text-sm font-bold text-slate-900">
                    {title}
                </p>

                <p className="mt-1 text-xs leading-5 text-slate-500">
                    {description}
                </p>
            </div>
        </li>
    );
}

export default function Show({
    invoice,
}) {
    const { flash = {} } =
        usePage().props;

    const [
        processingAction,
        setProcessingAction,
    ] = useState(null);

    const contract =
        invoice?.contract ?? {};

    const property =
        contract?.property ?? {};

    const customer =
        contract?.user ?? {};

    const status =
        statusDetails[invoice?.status] ?? {
            label:
                invoice?.status ??
                'غير محددة',

            badgeClasses:
                'bg-slate-100 text-slate-700 ring-slate-600/20',

            iconClasses:
                'bg-slate-100 text-slate-600',

            dotClasses:
                'bg-slate-500',

            Icon: ReceiptText,
        };

    const StatusIcon = status.Icon;

    const currency =
        property?.currency ?? '';

    const propertyName =
        property?.type ??
        property?.title ??
        property?.name ??
        'عقار غير متوفر';

    const propertyAddress = [
        property?.city,
        property?.address,
    ]
        .filter(Boolean)
        .join(' - ');

    const isUnpaid =
        invoice?.status === 'unpaid';

    const isPaid =
        invoice?.status === 'paid';

    const isCancelled =
        invoice?.status === 'cancelled';

    const isProcessing =
        processingAction !== null;

    const handlePay = () => {
        const confirmed =
            window.confirm(
                `هل أنت متأكد من تسجيل الفاتورة رقم #${invoice.id} كمدفوعة؟`
            );

        if (!confirmed) {
            return;
        }

        setProcessingAction('pay');

        router.patch(
            `/admin/invoices/${invoice.id}/pay`,
            {
                payment_date:
                    getTodayDate(),
            },
            {
                preserveScroll: true,

                onFinish: () =>
                    setProcessingAction(
                        null
                    ),
            }
        );
    };

    const handleCancel = () => {
        const confirmed =
            window.confirm(
                `هل أنت متأكد من إلغاء الفاتورة رقم #${invoice.id}؟`
            );

        if (!confirmed) {
            return;
        }

        setProcessingAction(
            'cancel'
        );

        router.patch(
            `/admin/invoices/${invoice.id}/cancel`,
            {},
            {
                preserveScroll: true,

                onFinish: () =>
                    setProcessingAction(
                        null
                    ),
            }
        );
    };

    return (
        <>
            <Head
                title={`الفاتورة #${invoice.id}`}
            />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                إدارة الفواتير
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                تفاصيل الفاتورة #
                                {invoice.id}
                            </h1>

                            <p className="mt-2 text-slate-500">
                                معلومات الفاتورة والعقد
                                والعميل والعقار المرتبط.
                            </p>
                        </div>

                        <Link
                            href="/admin/react-invoices"
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى الفواتير
                        </Link>
                    </div>

                    {flash?.success && (
                        <Alert type="success">
                            {flash.success}
                        </Alert>
                    )}

                    {flash?.error && (
                        <Alert type="error">
                            {flash.error}
                        </Alert>
                    )}

                    <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div className="border-b border-slate-200 bg-gradient-to-l from-slate-50 to-white px-6 py-7">
                            <div className="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                                <div className="flex items-start gap-4">
                                    <div
                                        className={`rounded-2xl p-4 ${status.iconClasses}`}
                                    >
                                        <StatusIcon className="h-8 w-8" />
                                    </div>

                                    <div>
                                        <div className="flex flex-wrap items-center gap-3">
                                            <h2 className="text-2xl font-bold text-slate-900">
                                                فاتورة #
                                                {invoice.id}
                                            </h2>

                                            <span
                                                className={`inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-bold ring-1 ring-inset ${status.badgeClasses}`}
                                            >
                                                <span
                                                    className={`h-2 w-2 rounded-full ${status.dotClasses}`}
                                                />

                                                {
                                                    status.label
                                                }
                                            </span>
                                        </div>

                                        <p className="mt-2 text-sm text-slate-500">
                                            مرتبطة بالعقد
                                            رقم #
                                            {contract?.id ??
                                                invoice.contract_id ??
                                                'غير محدد'}
                                        </p>
                                    </div>
                                </div>

                                <div className="lg:text-left">
                                    <p className="text-sm font-medium text-slate-500">
                                        قيمة الفاتورة
                                    </p>

                                    <p className="mt-1 text-3xl font-bold text-indigo-700">
                                        {formatAmount(
                                            invoice.amount,
                                            currency
                                        )}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="grid gap-6 p-6 lg:grid-cols-3">
                            <div className="lg:col-span-2">
                                <SectionTitle
                                    icon={ReceiptText}
                                    title="بيانات الفاتورة"
                                    description="المعلومات الأساسية وحالة الدفع."
                                />

                                <div className="mt-5 grid gap-4 sm:grid-cols-2">
                                    <InfoCard
                                        icon={Hash}
                                        label="رقم الفاتورة"
                                        value={`#${invoice.id}`}
                                    />

                                    <InfoCard
                                        icon={
                                            CircleDollarSign
                                        }
                                        label="قيمة الفاتورة"
                                        value={formatAmount(
                                            invoice.amount,
                                            currency
                                        )}
                                    />

                                    <InfoCard
                                        icon={StatusIcon}
                                        label="الحالة"
                                        value={
                                            status.label
                                        }
                                    />

                                    <InfoCard
                                        icon={
                                            CalendarDays
                                        }
                                        label="تاريخ الدفع"
                                        value={
                                            isPaid
                                                ? formatDate(
                                                      invoice.payment_date
                                                  )
                                                : 'لم يتم الدفع'
                                        }
                                    />

                                    <InfoCard
                                        icon={
                                            CalendarDays
                                        }
                                        label="تاريخ الإنشاء"
                                        value={formatDateTime(
                                            invoice.created_at
                                        )}
                                    />

                                    <InfoCard
                                        icon={RefreshCw}
                                        label="آخر تحديث"
                                        value={formatDateTime(
                                            invoice.updated_at
                                        )}
                                    />
                                </div>
                            </div>

                            <div className="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <h3 className="font-bold text-slate-900">
                                    ملخص الحالة
                                </h3>

                                <div className="mt-6">
                                    <StatusTimeline
                                        invoice={
                                            invoice
                                        }
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    <div className="grid gap-6 lg:grid-cols-2">
                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <SectionTitle
                                icon={FileText}
                                title="بيانات العقد"
                                description="العقد المرتبط بهذه الفاتورة."
                            />

                            {contract?.id ? (
                                <>
                                    <dl className="mt-5">
                                        <DetailsRow
                                            label="رقم العقد"
                                            value={`#${contract.id}`}
                                        />

                                        <DetailsRow
                                            label="حالة العقد"
                                            value={
                                                contractStatusLabels[
                                                    contract
                                                        .status
                                                ] ??
                                                contract.status ??
                                                'غير محدد'
                                            }
                                        />

                                        <DetailsRow
                                            label="تاريخ البداية"
                                            value={formatDate(
                                                contract.start_date
                                            )}
                                        />

                                        <DetailsRow
                                            label="تاريخ الانتهاء"
                                            value={formatDate(
                                                contract.end_date
                                            )}
                                        />

                                        <DetailsRow
                                            label="الشروط المالية"
                                            value={
                                                contract.financial_terms ??
                                                'لا توجد شروط مالية'
                                            }
                                        />
                                    </dl>

                                    <Link
                                        href={`/admin/react-contracts/${contract.id}`}
                                        className="mt-5 inline-flex items-center gap-2 font-semibold text-indigo-600 transition hover:text-indigo-800"
                                    >
                                        عرض تفاصيل
                                        العقد
                                    </Link>
                                </>
                            ) : (
                                <p className="mt-5 text-slate-500">
                                    العقد المرتبط
                                    بالفاتورة غير موجود.
                                </p>
                            )}
                        </section>

                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <SectionTitle
                                icon={Building2}
                                title="بيانات العقار"
                                description="العقار المرتبط بالعقد."
                                iconClasses="bg-blue-100 text-blue-600"
                            />

                            {property?.id ? (
                                <>
                                    <dl className="mt-5">
                                        <DetailsRow
                                            label="رقم العقار"
                                            value={`#${property.id}`}
                                        />

                                        <DetailsRow
                                            label="نوع العقار"
                                            value={
                                                propertyName
                                            }
                                        />

                                        <DetailsRow
                                            label="نوع العملية"
                                            value={
                                                property.purpose ===
                                                'rent'
                                                    ? 'إيجار'
                                                    : property.purpose ===
                                                        'sale'
                                                      ? 'بيع'
                                                      : property.purpose
                                            }
                                        />

                                        <DetailsRow
                                            label="العنوان"
                                            value={
                                                propertyAddress ||
                                                'غير محدد'
                                            }
                                        />

                                        <DetailsRow
                                            label="حالة العقار"
                                            value={
                                                property.status ??
                                                'غير محدد'
                                            }
                                        />
                                    </dl>

                                    <Link
                                        href={`/admin/react-properties/${property.id}`}
                                        className="mt-5 inline-flex items-center gap-2 font-semibold text-indigo-600 transition hover:text-indigo-800"
                                    >
                                        <MapPin className="h-4 w-4" />

                                        عرض تفاصيل
                                        العقار
                                    </Link>
                                </>
                            ) : (
                                <p className="mt-5 text-slate-500">
                                    العقار المرتبط
                                    بالعقد غير موجود.
                                </p>
                            )}
                        </section>
                    </div>

                    <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <SectionTitle
                            icon={UserRound}
                            title="بيانات العميل"
                            description="المستخدم المرتبط بالعقد."
                            iconClasses="bg-violet-100 text-violet-600"
                        />

                        {customer?.id ? (
                            <div className="mt-5 grid gap-4 sm:grid-cols-3">
                                <InfoCard
                                    icon={
                                        UserRound
                                    }
                                    label="الاسم"
                                    value={
                                        customer.name ??
                                        'غير محدد'
                                    }
                                />

                                <InfoCard
                                    icon={Hash}
                                    label="رقم المستخدم"
                                    value={`#${customer.id}`}
                                />

                                <InfoCard
                                    icon={FileText}
                                    label="البريد الإلكتروني"
                                    value={
                                        customer.email ??
                                        'غير محدد'
                                    }
                                />
                            </div>
                        ) : (
                            <p className="mt-5 text-slate-500">
                                العميل المرتبط بالعقد
                                غير موجود.
                            </p>
                        )}
                    </section>

                    <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <h2 className="text-xl font-bold text-slate-900">
                                    إجراءات الفاتورة
                                </h2>

                                <p className="mt-1 text-sm text-slate-500">
                                    تعديل الفاتورة أو
                                    تغيير حالتها حسب
                                    وضعها الحالي.
                                </p>
                            </div>

                            <div className="flex flex-wrap gap-3">
                                <Link
                                    href="/admin/react-invoices"
                                    className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                                >
                                    <ArrowRight className="h-5 w-5" />

                                    رجوع
                                </Link>

                                {!isCancelled && (
                                    <Link
                                        href={`/admin/react-invoices/${invoice.id}/edit`}
                                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-500 px-4 py-2.5 font-semibold text-white transition hover:bg-amber-600"
                                    >
                                        <Pencil className="h-5 w-5" />

                                        تعديل
                                        الفاتورة
                                    </Link>
                                )}

                                {isUnpaid && (
                                    <button
                                        type="button"
                                        onClick={
                                            handlePay
                                        }
                                        disabled={
                                            isProcessing
                                        }
                                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                                    >
                                        {processingAction ===
                                        'pay' ? (
                                            <RefreshCw className="h-5 w-5 animate-spin" />
                                        ) : (
                                            <CheckCircle2 className="h-5 w-5" />
                                        )}

                                        {processingAction ===
                                        'pay'
                                            ? 'جاري تسجيل الدفع...'
                                            : 'تسجيل كمدفوعة'}
                                    </button>
                                )}

                                {!isCancelled && (
                                    <button
                                        type="button"
                                        onClick={
                                            handleCancel
                                        }
                                        disabled={
                                            isProcessing
                                        }
                                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
                                    >
                                        {processingAction ===
                                        'cancel' ? (
                                            <RefreshCw className="h-5 w-5 animate-spin" />
                                        ) : (
                                            <Ban className="h-5 w-5" />
                                        )}

                                        {processingAction ===
                                        'cancel'
                                            ? 'جاري الإلغاء...'
                                            : 'إلغاء الفاتورة'}
                                    </button>
                                )}

                                {isPaid && (
                                    <span className="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2.5 font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                        <CheckCircle2 className="h-5 w-5" />

                                        تم دفع
                                        الفاتورة
                                    </span>
                                )}

                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}