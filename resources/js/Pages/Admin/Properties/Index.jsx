import React, { useState } from 'react';
import { getPropertyImage } from '../../../utils/propertyImage';
import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    Trash2,
    Building2,
    CheckCircle2,
    Clock3,
    Eye,
    MapPin,
    Pencil,
    Search,
    UserRound,
    XCircle,
    Plus,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const statusSettings = {
    pending: {
        label: 'قيد المراجعة',
        className: 'bg-amber-100 text-amber-700',
        icon: Clock3,
    },

    approved: {
        label: 'تمت الموافقة',
        className: 'bg-emerald-100 text-emerald-700',
        icon: CheckCircle2,
    },

    rejected: {
        label: 'مرفوض',
        className: 'bg-red-100 text-red-700',
        icon: XCircle,
    },
};

const purposeLabels = {
    sale: 'للبيع',
    rent: 'للإيجار',
};

function StatusBadge({ status }) {
    const settings =
        statusSettings[status] ?? statusSettings.pending;

    const Icon = settings.icon;

    return (
        <span
            className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium ${settings.className}`}
        >
            <Icon className="h-4 w-4" />

            {settings.label}
        </span>
    );
}

function FilterCard({
    href,
    title,
    count,
    active,
    icon: Icon,
}) {
    return (
        <Link
            href={href}
            preserveScroll
            className={`rounded-2xl border p-5 transition ${active
                    ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-100'
                    : 'border-slate-200 bg-white hover:border-indigo-300 hover:shadow-md'
                }`}
        >
            <div className="flex items-center justify-between">
                <div>
                    <p className="text-sm text-slate-500">
                        {title}
                    </p>

                    <p className="mt-2 text-3xl font-bold text-slate-900">
                        {count ?? 0}
                    </p>
                </div>

                <div
                    className={`rounded-2xl p-3 ${active
                            ? 'bg-indigo-600 text-white'
                            : 'bg-slate-100 text-slate-600'
                        }`}
                >
                    <Icon className="h-6 w-6" />
                </div>
            </div>
        </Link>
    );
}

export default function Index({
    properties,
    filters = {},
    counts = {},
}) {
    const { flash } = usePage().props;

    const currentStatus =
        filters?.status ?? 'pending';

    const [search, setSearch] = useState(
        filters?.search ?? ''
    );

    const [processingId, setProcessingId] =
        useState(null);

    const propertyItems =
        properties?.data ?? [];

    const submitSearch = (event) => {
        event.preventDefault();

        router.get(
            '/admin/react-properties',
            {
                status: currentStatus,
                search: search.trim(),
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );
    };

    const approveProperty = (propertyId) => {
        const confirmed = window.confirm(
            'هل تريد الموافقة على العقار؟'
        );

        if (!confirmed) {
            return;
        }

        router.patch(
            `/admin/react-properties/${propertyId}/approve`,
            {},
            {
                preserveScroll: true,

                onStart: () => {
                    setProcessingId(propertyId);
                },

                onFinish: () => {
                    setProcessingId(null);
                },
            }
        );
    };

    const rejectProperty = (propertyId) => {
        const confirmed = window.confirm(
            'هل تريد رفض العقار؟'
        );
     

        if (!confirmed) {
            return;
        }

        router.patch(
            `/admin/react-properties/${propertyId}/reject`,
            {},
            {
                preserveScroll: true,

                onStart: () => {
                    setProcessingId(propertyId);
                },

                onFinish: () => {
                    setProcessingId(null);
                },
            }
        );
    };
       const deleteProperty = (propertyId) => {
    const confirmed = window.confirm(
        'هل أنت متأكد من حذف هذا العقار؟ لا يمكن التراجع عن هذه العملية.'
    );

    if (!confirmed) {
        return;
    }

    router.delete(
        `/admin/react-properties/${propertyId}`,
        {
            preserveScroll: true,

            onStart: () => {
                setProcessingId(propertyId);
            },

            onFinish: () => {
                setProcessingId(null);
            },
        }
    );
};

    return (
        <>
            <Head title="إدارة العقارات" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-medium text-indigo-600">
                                لوحة تحكم الأدمن
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                إدارة العقارات
                            </h1>

                            <p className="mt-2 text-slate-500">
                                مراجعة العقارات والموافقة عليها
                                أو رفضها.
                            </p>
                        </div>

                     <div className="flex flex-wrap gap-3">

    <a
    href="/add-new-property"
    className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 font-semibold text-white transition hover:bg-indigo-700"
>
    <Plus className="h-5 w-5" />
    إضافة عقار
</a>

    <Link
        href="/admin/react-dashboard"
        className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-medium text-slate-700 transition hover:bg-slate-100"
    >
        العودة إلى لوحة التحكم
    </Link>

</div>
                    </div>

                    {flash?.success && (
                        <div className="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    {flash?.error && (
                        <div className="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
                            {flash.error}
                        </div>
                    )}

                    <section className="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <FilterCard
                            title="كل العقارات"
                            count={counts?.all}
                            href="/admin/react-properties?status=all"
                            active={currentStatus === 'all'}
                            icon={Building2}
                        />

                        <FilterCard
                            title="قيد المراجعة"
                            count={counts?.pending}
                            href="/admin/react-properties?status=pending"
                            active={currentStatus === 'pending'}
                            icon={Clock3}
                        />

                        <FilterCard
                            title="العقارات المقبولة"
                            count={counts?.approved}
                            href="/admin/react-properties?status=approved"
                            active={currentStatus === 'approved'}
                            icon={CheckCircle2}
                        />

                        <FilterCard
                            title="العقارات المرفوضة"
                            count={counts?.rejected}
                            href="/admin/react-properties?status=rejected"
                            active={currentStatus === 'rejected'}
                            icon={XCircle}
                        />
                    </section>

                    <form
                        onSubmit={submitSearch}
                        className="mb-8 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:flex-row"
                    >
                        <div className="relative flex-1">
                            <Search className="absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />

                            <input
                                type="search"
                                value={search}
                                onChange={(event) =>
                                    setSearch(
                                        event.target.value
                                    )
                                }
                                placeholder="ابحث بالنوع أو المدينة أو العنوان أو المالك..."
                                className="w-full rounded-xl border border-slate-300 py-3 pr-11 pl-4 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            />
                        </div>

                        <button
                            type="submit"
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700"
                        >
                            <Search className="h-5 w-5" />

                            بحث
                        </button>

                        {filters?.search && (
                            <Link
                                href={`/admin/react-properties?status=${currentStatus}`}
                                className="inline-flex items-center justify-center rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                مسح البحث
                            </Link>
                        )}
                    </form>

                    {filters?.search && (
                        <div className="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-600">
                            <span>نتائج البحث عن:</span>

                            <span className="rounded-full bg-indigo-100 px-3 py-1 font-semibold text-indigo-700">
                                {filters.search}
                            </span>
                        </div>
                    )}

                    {propertyItems.length === 0 ? (
                        <div className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <Building2 className="mx-auto h-12 w-12 text-slate-300" />

                            <h2 className="mt-4 text-lg font-semibold text-slate-800">
                                لا توجد عقارات ضمن هذه الحالة
                            </h2>

                            <p className="mt-2 text-sm text-slate-500">
                                جرّب تغيير حالة التصفية أو مسح
                                البحث.
                            </p>
                        </div>
                    ) : (
                        <section className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                            {propertyItems.map(
                                (property) => (
                                    <article
                                        key={property.id}
                                        className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        <div className="border-b border-slate-100 bg-slate-50 p-5">
                                            <div className="flex items-start justify-between gap-3">
                                                <div>
                                                    <p className="text-xs text-slate-500">
                                                        العقار رقم
                                                    </p>

                                                    <h2 className="mt-1 text-xl font-bold text-slate-900">
                                                        #{property.id}
                                                    </h2>
                                                </div>

                                                <StatusBadge
                                                    status={
                                                        property.approval_status
                                                    }
                                                />
                                                {property.contract_id && (
    <Link
        href={`/admin/react-contracts/${property.contract_id}`}
        className="mt-2 inline-flex rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-700 hover:bg-violet-200"
    >
        مرتبط بعقد #{property.contract_id}
    </Link>
)}
                                            </div>
                                        </div>

                                        <div className="space-y-4 p-5">
                                            <div className="flex items-center gap-3 text-slate-600">
                                                <Building2 className="h-5 w-5 text-indigo-500" />

                                                <span>
                                                    {property.type ??
                                                        'نوع غير محدد'}
                                                </span>

                                                <span className="rounded-full bg-slate-100 px-2.5 py-1 text-xs">
                                                    {purposeLabels[
                                                        property
                                                            .purpose
                                                    ] ??
                                                        property.purpose ??
                                                        'غير محدد'}
                                                </span>
                                            </div>

                                            <div className="flex items-start gap-3 text-slate-600">
                                                <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-indigo-500" />

                                                <span>
                                                    {property.city ??
                                                        'مدينة غير محددة'}

                                                    {property.address
                                                        ? `، ${property.address}`
                                                        : ''}
                                                </span>
                                            </div>

                                            <div className="flex items-start gap-3 text-slate-600">
                                                <UserRound className="mt-0.5 h-5 w-5 shrink-0 text-indigo-500" />

                                                <div>
                                                    <p className="font-medium text-slate-800">
                                                        {property
                                                            .user
                                                            ?.name ??
                                                            'مالك غير معروف'}
                                                    </p>

                                                    <p className="text-sm text-slate-500">
                                                        {property
                                                            .user
                                                            ?.email ??
                                                            ''}
                                                    </p>
                                                </div>
                                            </div>

                                            <div className="rounded-xl bg-slate-50 p-4">
                                                <p className="text-sm text-slate-500">
                                                    السعر
                                                </p>

                                                <p className="mt-1 text-2xl font-bold text-indigo-700">
                                                    {Number(
                                                        property.price ??
                                                        0
                                                    ).toLocaleString(
                                                        'ar-SY'
                                                    )}

                                                    <span className="mr-2 text-sm font-medium">
                                                        {property.currency ??
                                                            ''}
                                                    </span>
                                                </p>
                                            </div>

                                            {property.description && (
                                                <p className="line-clamp-3 text-sm leading-7 text-slate-500">
                                                    {
                                                        property.description
                                                    }
                                                </p>
                                            )}
                                            <div className="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                                                <Link
                                                    href={`/admin/react-properties/${property.id}`}
                                                    className="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                                                >
                                                    <Eye className="h-4 w-4" />

                                                    عرض التفاصيل
                                                </Link>

                                                <Link
                                                    href={`/admin/react-properties/${property.id}/edit`}
                                                    className="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-amber-500 px-3 py-2.5 text-sm font-medium text-white transition hover:bg-amber-600"
                                                >
                                                    <Pencil className="h-4 w-4" />

                                                    تعديل
                                                </Link>

                                                <button
                                                    type="button"
                                                    onClick={() => deleteProperty(property.id)}
                                                    className="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-rose-600 px-3 py-2.5 text-sm font-medium text-white transition hover:bg-rose-700"
                                                >
                                                    <Trash2 className="h-4 w-4" />

                                                    حذف
                                                </button>

                                                {property.approval_status !== 'approved' && (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            approveProperty(property.id)
                                                        }
                                                        disabled={
                                                            processingId === property.id
                                                        }
                                                        className="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-3 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                                                    >
                                                        <CheckCircle2 className="h-4 w-4" />

                                                        موافقة
                                                    </button>
                                                )}

                                                {property.approval_status !== 'rejected' && (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            rejectProperty(property.id)
                                                        }
                                                        disabled={
                                                            processingId === property.id
                                                        }
                                                        className="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-red-600 px-3 py-2.5 text-sm font-medium text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
                                                    >
                                                        <XCircle className="h-4 w-4" />

                                                        رفض
                                                    </button>
                                                )}
                                            </div>
                                        </div>
                                    </article>
                                )
                            )}
                        </section>
                    )}

                    {properties?.links?.length > 3 && (
                        <nav className="mt-10 flex flex-wrap justify-center gap-2">
                            {properties.links.map(
                                (link, index) => (
                                    <Link
                                        key={index}
                                        href={link.url ?? '#'}
                                        preserveScroll
                                        className={`rounded-lg border px-4 py-2 text-sm ${link.active
                                                ? 'border-indigo-600 bg-indigo-600 text-white'
                                                : 'border-slate-300 bg-white text-slate-600 hover:bg-slate-100'
                                            } ${!link.url
                                                ? 'pointer-events-none opacity-40'
                                                : ''
                                            }`}
                                        dangerouslySetInnerHTML={{
                                            __html: link.label,
                                        }}
                                    />
                                )
                            )}
                        </nav>
                    )}
                </div>
            </main>
        </>
    );
}