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
    FileCheck2,
    FileText,
    MapPin,
    Pencil,
    Printer,
    Trash2,
    UserRound,
} from 'lucide-react';

import Navbar from '../../Components/Navbar';

const statusDetails = {
    draft: {
        label: 'مسودة',
        classes: 'bg-amber-100 text-amber-700',
        iconClasses: 'bg-amber-100 text-amber-600',
        Icon: Clock3,
    },

    active: {
        label: 'نشط',
        classes: 'bg-emerald-100 text-emerald-700',
        iconClasses: 'bg-emerald-100 text-emerald-600',
        Icon: CheckCircle2,
    },

    completed: {
        label: 'مكتمل',
        classes: 'bg-blue-100 text-blue-700',
        iconClasses: 'bg-blue-100 text-blue-600',
        Icon: FileCheck2,
    },

    expired: {
        label: 'منتهي',
        classes: 'bg-orange-100 text-orange-700',
        iconClasses: 'bg-orange-100 text-orange-600',
        Icon: CalendarDays,
    },

    cancelled: {
        label: 'ملغى',
        classes: 'bg-red-100 text-red-700',
        iconClasses: 'bg-red-100 text-red-600',
        Icon: Ban,
    },
};

function formatDate(value) {
    if (!value) {
        return 'غير محدد';
    }

    return new Intl.DateTimeFormat('ar-SY', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(new Date(value));
}

function formatPrice(price, currency) {
    if (price === null || price === undefined) {
        return 'غير محدد';
    }

    const number = Number(price);

    if (Number.isNaN(number)) {
        return `${price} ${currency ?? ''}`;
    }

    return `${new Intl.NumberFormat('ar-SY').format(number)} ${currency ?? ''
        }`;
}

function DetailCard({
    icon: Icon,
    title,
    value,
    description,
}) {
    return (
        <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div className="flex items-start gap-3">
                <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                    <Icon className="h-5 w-5" />
                </div>

                <div className="min-w-0">
                    <p className="text-sm font-medium text-slate-500">
                        {title}
                    </p>

                    <p className="mt-1 break-words font-bold text-slate-900">
                        {value}
                    </p>

                    {description && (
                        <p className="mt-1 break-words text-sm text-slate-500">
                            {description}
                        </p>
                    )}
                </div>
            </div>
        </div>
    );
}

export default function Show({ contract }) {
    const { flash } = usePage().props;

    const status =
        statusDetails[contract.status] ??
        statusDetails.draft;

    const StatusIcon = status.Icon;

    const approveContract = () => {
        const confirmed = window.confirm(
            `هل أنت متأكد من اعتماد العقد رقم ${contract.id}؟`
        );

        if (!confirmed) {
            return;
        }

        router.patch(
            `/admin/contracts/${contract.id}/approve`,
            {},
            {
                preserveScroll: true,
            }
        );
    };

    const cancelContract = () => {
        const confirmed = window.confirm(
            `هل أنت متأكد من إلغاء العقد رقم ${contract.id}؟`
        );

        if (!confirmed) {
            return;
        }

        router.patch(
            `/admin/contracts/${contract.id}/cancel`,
            {},
            {
                preserveScroll: true,
            }
        );
    };
    const deleteContract = () => {
        const confirmed = window.confirm(
            `هل أنت متأكد من حذف العقد رقم ${contract.id} نهائيًا؟`
        );

        if (!confirmed) {
            return;
        }

        router.delete(
            `/admin/contracts/${contract.id}`,
            {
                preserveScroll: true,
            }
        );
    };

    return (
        <>
            <Head title={`تفاصيل العقد #${contract.id}`} />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                إدارة العقود
                            </p>

                            <div className="mt-1 flex flex-wrap items-center gap-3">
                                <h1 className="text-3xl font-bold text-slate-900">
                                    العقد #{contract.id}
                                </h1>

                                <span
                                    className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-bold ${status.classes}`}
                                >
                                    <StatusIcon className="h-4 w-4" />

                                    {status.label}
                                </span>
                            </div>

                            <p className="mt-2 text-slate-500">
                                عرض بيانات العقد والعقار والعميل
                                والشروط المالية.
                            </p>
                        </div>

                        <Link
                            href="/admin/react-contracts"
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى العقود
                        </Link>
                    </div>

                    {flash?.success && (
                        <div className="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 font-medium text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    {flash?.error && (
                        <div className="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 font-medium text-red-700">
                            {flash.error}
                        </div>
                    )}

                    <section className="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div className="flex items-center gap-4">
                                <div
                                    className={`rounded-2xl p-4 ${status.iconClasses}`}
                                >
                                    <StatusIcon className="h-8 w-8" />
                                </div>

                                <div>
                                    <p className="text-sm text-slate-500">
                                        حالة العقد الحالية
                                    </p>

                                    <h2 className="mt-1 text-2xl font-bold text-slate-900">
                                        {status.label}
                                    </h2>

                                    <p className="mt-1 text-sm text-slate-500">
                                        تاريخ الإنشاء:{' '}
                                        {formatDate(
                                            contract.created_at
                                        )}
                                    </p>
                                </div>
                            </div>

                            <div className="flex flex-wrap gap-2">
                                <Link
                                    href={`/admin/react-contracts/${contract.id}/edit`}
                                    className="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2.5 font-semibold text-white transition hover:bg-amber-600"
                                >
                                    <Pencil className="h-5 w-5" />

                                    تعديل العقد
                                </Link>

                                <a
                                    href={`/admin/contracts/${contract.id}/print`}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                                >
                                    <Printer className="h-5 w-5" />

                                    طباعة
                                </a>

                                {contract.status === 'draft' && (
                                    <button
                                        type="button"
                                        onClick={approveContract}
                                        className="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 font-semibold text-white transition hover:bg-emerald-700"
                                    >
                                        <CheckCircle2 className="h-5 w-5" />

                                        اعتماد العقد
                                    </button>
                                )}

                                {![
                                    'cancelled',
                                    'completed',
                                ].includes(contract.status) && (
                                        <button
                                            type="button"
                                            onClick={cancelContract}
                                            className="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 font-semibold text-white transition hover:bg-red-700"
                                        >
                                            <Ban className="h-5 w-5" />

                                            إلغاء العقد
                                        </button>
                                    )}
                                {['draft', 'cancelled'].includes(
                                    contract.status
                                ) && (
                                        <button
                                            type="button"
                                            onClick={deleteContract}
                                            className="inline-flex items-center gap-2 rounded-xl border border-red-300 bg-white px-4 py-2.5 font-semibold text-red-600 transition hover:bg-red-50"
                                        >
                                            <Trash2 className="h-5 w-5" />

                                            حذف العقد
                                        </button>
                                    )}
                            </div>
                        </div>
                    </section>

                    <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <DetailCard
                            icon={FileText}
                            title="رقم العقد"
                            value={`#${contract.id}`}
                        />

                        <DetailCard
                            icon={CalendarDays}
                            title="تاريخ البداية"
                            value={formatDate(
                                contract.start_date
                            )}
                        />

                        <DetailCard
                            icon={CalendarDays}
                            title="تاريخ الانتهاء"
                            value={formatDate(
                                contract.end_date
                            )}
                        />

                        <DetailCard
                            icon={Clock3}
                            title="آخر تعديل"
                            value={formatDate(
                                contract.updated_at
                            )}
                        />
                    </div>

                    <div className="mt-6 grid gap-6 lg:grid-cols-2">
                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-5 flex items-center gap-3 border-b border-slate-200 pb-4">
                                <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                                    <Building2 className="h-6 w-6" />
                                </div>

                                <div>
                                    <h2 className="text-xl font-bold text-slate-900">
                                        بيانات العقار
                                    </h2>

                                    <p className="text-sm text-slate-500">
                                        العقار المرتبط بالعقد.
                                    </p>
                                </div>
                            </div>

                            {contract.property ? (
                                <div className="space-y-4">
                                    <div>
                                        <p className="text-sm text-slate-500">
                                            نوع العقار
                                        </p>

                                        <p className="mt-1 font-bold text-slate-900">
                                            {contract.property.type ??
                                                'غير محدد'}
                                        </p>
                                    </div>

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            نوع العملية
                                        </p>

                                        <p className="mt-1 font-bold text-slate-900">
                                            {contract.property
                                                .purpose === 'rent'
                                                ? 'إيجار'
                                                : 'بيع'}
                                        </p>
                                    </div>

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            العنوان
                                        </p>

                                        <p className="mt-1 flex items-start gap-2 font-bold text-slate-900">
                                            <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-slate-400" />

                                            <span>
                                                {contract.property
                                                    .city ?? ''}

                                                {contract.property
                                                    .address
                                                    ? ` - ${contract.property.address}`
                                                    : ''}
                                            </span>
                                        </p>
                                    </div>

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            سعر العقار
                                        </p>

                                        <p className="mt-1 font-bold text-indigo-700">
                                            {formatPrice(
                                                contract.property
                                                    .price,
                                                contract.property
                                                    .currency
                                            )}
                                        </p>
                                    </div>

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            حالة العقار
                                        </p>

                                        <p className="mt-1 font-bold text-slate-900">
                                            {contract.property
                                                .status ??
                                                'غير محدد'}
                                        </p>
                                    </div>
                                </div>
                            ) : (
                                <p className="text-slate-500">
                                    العقار المرتبط بهذا العقد غير
                                    موجود.
                                </p>
                            )}
                        </section>

                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-5 flex items-center gap-3 border-b border-slate-200 pb-4">
                                <div className="rounded-xl bg-blue-100 p-3 text-blue-600">
                                    <UserRound className="h-6 w-6" />
                                </div>

                                <div>
                                    <h2 className="text-xl font-bold text-slate-900">
                                        بيانات العميل
                                    </h2>

                                    <p className="text-sm text-slate-500">
                                        المستخدم المرتبط بالعقد.
                                    </p>
                                </div>
                            </div>

                            {contract.user ? (
                                <div className="space-y-4">
                                    <div>
                                        <p className="text-sm text-slate-500">
                                            الاسم
                                        </p>

                                        <p className="mt-1 font-bold text-slate-900">
                                            {contract.user.name ??
                                                'غير محدد'}
                                        </p>
                                    </div>

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            البريد الإلكتروني
                                        </p>

                                        <p className="mt-1 break-all font-bold text-slate-900">
                                            {contract.user.email ??
                                                'غير محدد'}
                                        </p>
                                    </div>

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            رقم المستخدم
                                        </p>

                                        <p className="mt-1 font-bold text-slate-900">
                                            #{contract.user.id}
                                        </p>
                                    </div>
                                </div>
                            ) : (
                                <p className="text-slate-500">
                                    المستخدم المرتبط بهذا العقد غير
                                    موجود.
                                </p>
                            )}
                        </section>
                    </div>

                    <div className="mt-6 grid gap-6 lg:grid-cols-2">
                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-4 flex items-center gap-3">
                                <div className="rounded-xl bg-violet-100 p-3 text-violet-600">
                                    <FileText className="h-6 w-6" />
                                </div>

                                <h2 className="text-xl font-bold text-slate-900">
                                    تفاصيل العقد
                                </h2>
                            </div>

                            <div className="min-h-32 whitespace-pre-wrap rounded-xl bg-slate-50 p-4 leading-8 text-slate-700">
                                {contract.rental_details ||
                                    'لا توجد تفاصيل إضافية للعقد.'}
                            </div>
                        </section>

                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-4 flex items-center gap-3">
                                <div className="rounded-xl bg-emerald-100 p-3 text-emerald-600">
                                    <CircleDollarSign className="h-6 w-6" />
                                </div>

                                <h2 className="text-xl font-bold text-slate-900">
                                    الشروط المالية
                                </h2>
                            </div>

                            <div className="min-h-32 whitespace-pre-wrap rounded-xl bg-slate-50 p-4 leading-8 text-slate-700">
                                {contract.financial_terms ||
                                    'لا توجد شروط مالية إضافية.'}
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </>
    );
}