import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    Ban,
    Building2,
    CalendarDays,
    CheckCircle2,
    Clock3,
    Eye,
    FileCheck2,
    FileText,
    Plus,
    Search,
    UserRound,
} from 'lucide-react';

import { useState } from 'react';

import Navbar from '../../Components/Navbar';

const statusOptions = [
    {
        value: 'all',
        label: 'جميع العقود',
        countKey: 'all',
        icon: FileText,
        classes: 'bg-slate-100 text-slate-700',
    },
  
    {
    value: 'pending',
    label: 'بانتظار المراجعة',
    countKey: 'pending',
    icon: Clock3,
    classes: 'bg-blue-100 text-blue-700',
},
{
    value: 'rejected',
    label: 'المرفوضة',
    countKey: 'rejected',
    icon: Ban,
    classes: 'bg-red-100 text-red-700',
},
    {
        value: 'active',
        label: 'النشطة',
        countKey: 'active',
        icon: CheckCircle2,
        classes: 'bg-emerald-100 text-emerald-700',
    },
    {
        value: 'completed',
        label: 'المكتملة',
        countKey: 'completed',
        icon: FileCheck2,
        classes: 'bg-blue-100 text-blue-700',
    },
    {
        value: 'expired',
        label: 'المنتهية',
        countKey: 'expired',
        icon: CalendarDays,
        classes: 'bg-orange-100 text-orange-700',
    },
    {
        value: 'cancelled',
        label: 'الملغاة',
        countKey: 'cancelled',
        icon: Ban,
        classes: 'bg-red-100 text-red-700',
    },
];

const statusDetails = {
    pending: {
    label: 'بانتظار المراجعة',
    classes: 'bg-blue-100 text-blue-700',
},

rejected: {
    label: 'مرفوض',
    classes: 'bg-red-100 text-red-700',
},
    draft: {
        label: 'مسودة',
        classes: 'bg-amber-100 text-amber-700',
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
        classes: 'bg-orange-100 text-orange-700',
    },
    cancelled: {
        label: 'ملغى',
        classes: 'bg-red-100 text-red-700',
    },
};

function formatDate(value) {
    if (!value) {
        return 'غير محدد';
    }

    return new Intl.DateTimeFormat('ar-SY', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    }).format(new Date(value));
}

function getPaginationLabel(label) {
    if (label.includes('Previous')) {
        return 'السابق';
    }

    if (label.includes('Next')) {
        return 'التالي';
    }

    return label
        .replace('&laquo;', '')
        .replace('&raquo;', '');
}

export default function Index({
    contracts,
    filters = {},
    counts = {},
}) {
    const { flash } = usePage().props;

    const [search, setSearch] = useState(
        filters.search ?? ''
    );

    const currentStatus = filters.status ?? '';

    const submitSearch = (event) => {
        event.preventDefault();

        router.get(
            '/admin/react-contracts',
            {
                search,
                status: currentStatus,
            },
            {
                preserveState: true,
                replace: true,
            }
        );
    };

    const approveContract = (contract) => {
        const confirmed = window.confirm(
            `هل أنت متأكد من اعتماد العقد رقم ${contract.id}؟`
        );

        if (!confirmed) {
            return;
        }

        router.patch(
            `/admin/react-contracts/${contract.id}/approve`,
            {},
            {
                preserveScroll: true,
            }
        );
    };

    const cancelContract = (contract) => {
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

    return (
        <>
            <Head title="إدارة العقود" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                لوحة تحكم الأدمن
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                إدارة العقود
                            </h1>

                            <p className="mt-2 text-slate-500">
                                متابعة العقود واعتمادها أو
                                إلغاؤها وعرض تفاصيلها.
                            </p>
                        </div>

                        <Link
                            href="/admin/react-contracts/create"
                            className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                        >
                            <Plus className="h-5 w-5" />

                            إنشاء عقد جديد
                        </Link>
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

                    <div className="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-7">
                        {statusOptions.map((option) => {
                            const Icon = option.icon;

                            const isActive =
                                currentStatus === option.value;

                            return (
                                <Link
                                    key={option.countKey}
                                    href="/admin/react-contracts"
                                    data={{
                                        status: option.value,
                                        search:
                                            filters.search ?? '',
                                    }}
                                    preserveState
                                    className={`rounded-2xl border bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md ${
                                        isActive
                                            ? 'border-indigo-500 ring-2 ring-indigo-100'
                                            : 'border-slate-200'
                                    }`}
                                >
                                    <div className="flex items-center justify-between gap-3">
                                        <div
                                            className={`rounded-xl p-2.5 ${option.classes}`}
                                        >
                                            <Icon className="h-5 w-5" />
                                        </div>

                                        <span className="text-2xl font-bold text-slate-900">
                                            {counts[
                                                option.countKey
                                            ] ?? 0}
                                        </span>
                                    </div>

                                    <p className="mt-3 text-sm font-semibold text-slate-700">
                                        {option.label}
                                    </p>
                                </Link>
                            );
                        })}
                    </div>

                    <form
                        onSubmit={submitSearch}
                        className="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
                    >
                        <div className="flex flex-col gap-3 sm:flex-row">
                            <div className="relative flex-1">
                                <Search className="absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />

                                <input
                                    type="search"
                                    value={search}
                                    onChange={(event) =>
                                        setSearch(
                                            event.target.value
                                        )
                                    }
                                    placeholder="ابحث برقم العقد، العميل، البريد، نوع العقار أو المدينة..."
                                    className="w-full rounded-xl border border-slate-300 py-3 pl-4 pr-12 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                />
                            </div>

                            <button
                                type="submit"
                                className="rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800"
                            >
                                بحث
                            </button>

                            {(search ||
                                currentStatus) && (
                                <Link
                                       href="/admin/react-contracts?status=all"
                                    className="rounded-xl border border-slate-300 bg-white px-6 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-100"
                                >
                                    مسح
                                </Link>
                            )}
                        </div>
                    </form>

                    {contracts.data.length === 0 ? (
                        <div className="rounded-2xl border border-dashed border-slate-300 bg-white py-20 text-center">
                            <FileText className="mx-auto h-16 w-16 text-slate-300" />

                            <h2 className="mt-4 text-xl font-bold text-slate-800">
                                لا توجد عقود
                            </h2>

                            <p className="mt-2 text-slate-500">
                                لا توجد نتائج مطابقة للبحث أو
                                الفلتر الحالي.
                            </p>
                        </div>
                    ) : (
                        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-slate-200">
                                    <thead className="bg-slate-50">
                                        <tr>
                                            <th className="px-5 py-4 text-right text-sm font-semibold text-slate-600">
                                                العقد
                                            </th>

                                            <th className="px-5 py-4 text-right text-sm font-semibold text-slate-600">
                                                العقار
                                            </th>

                                            <th className="px-5 py-4 text-right text-sm font-semibold text-slate-600">
                                                العميل
                                            </th>

                                            <th className="px-5 py-4 text-right text-sm font-semibold text-slate-600">
                                                المدة
                                            </th>

                                            <th className="px-5 py-4 text-right text-sm font-semibold text-slate-600">
                                                الحالة
                                            </th>

                                            <th className="px-5 py-4 text-center text-sm font-semibold text-slate-600">
                                                الإجراءات
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody className="divide-y divide-slate-100">
                                        {contracts.data.map(
                                            (contract) => {
                                                const status =
                                                    statusDetails[
                                                        contract
                                                            .status
                                                    ] ??
                                                    statusDetails
                                                        .draft;

                                                return (
                                                    <tr
                                                        key={
                                                            contract.id
                                                        }
                                                        className="transition hover:bg-slate-50"
                                                    >
                                                        <td className="whitespace-nowrap px-5 py-5">
                                                            <p className="font-bold text-slate-900">
                                                                #
                                                                {
                                                                    contract.id
                                                                }
                                                            </p>

                                                            <p className="mt-1 text-xs text-slate-500">
                                                                أُنشئ{' '}
                                                                {formatDate(
                                                                    contract.created_at
                                                                )}
                                                            </p>
                                                        </td>

                                                        <td className="px-5 py-5">
                                                            <div className="flex items-start gap-3">
                                                                <div className="rounded-lg bg-indigo-100 p-2 text-indigo-600">
                                                                    <Building2 className="h-5 w-5" />
                                                                </div>

                                                                <div>
                                                                    <p className="font-semibold text-slate-800">
                                                                        {contract
                                                                            .property
                                                                            ?.type ??
                                                                            'عقار محذوف'}
                                                                    </p>

                                                                    <p className="mt-1 text-sm text-slate-500">
                                                                        {contract
                                                                            .property
                                                                            ?.city ??
                                                                            ''}
                                                                        {contract
                                                                            .property
                                                                            ?.address
                                                                            ? ` - ${contract.property.address}`
                                                                            : ''}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td className="px-5 py-5">
                                                            <div className="flex items-start gap-3">
                                                                <UserRound className="mt-0.5 h-5 w-5 text-slate-400" />

                                                                <div>
                                                                    <p className="font-semibold text-slate-800">
                                                                        {contract
                                                                            .user
                                                                            ?.name ??
                                                                            'مستخدم محذوف'}
                                                                    </p>

                                                                    <p className="mt-1 text-sm text-slate-500">
                                                                        {contract
                                                                            .user
                                                                            ?.email ??
                                                                            ''}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td className="whitespace-nowrap px-5 py-5 text-sm text-slate-600">
                                                            <p>
                                                                من:{' '}
                                                                {formatDate(
                                                                    contract.start_date
                                                                )}
                                                            </p>

                                                            <p className="mt-1">
                                                                إلى:{' '}
                                                                {formatDate(
                                                                    contract.end_date
                                                                )}
                                                            </p>
                                                        </td>

                                                        <td className="whitespace-nowrap px-5 py-5">
                                                            <span
                                                                className={`inline-flex rounded-full px-3 py-1.5 text-xs font-bold ${status.classes}`}
                                                            >
                                                                {
                                                                    status.label
                                                                }
                                                            </span>
                                                        </td>

                                                        <td className="px-5 py-5">
                                                            <div className="flex flex-wrap items-center justify-center gap-2">
                                                                <Link
                                                                    href={`/admin/react-contracts/${contract.id}`}
                                                                    className="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                                                >
                                                                    <Eye className="h-4 w-4" />

                                                                    التفاصيل
                                                                </Link>

                                                                {contract.status ===
                                                                    'pending' && (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() =>
                                                                            approveContract(
                                                                                contract
                                                                            )
                                                                        }
                                                                        className="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700"
                                                                    >
                                                                        <CheckCircle2 className="h-4 w-4" />

                                                                        اعتماد
                                                                    </button>
                                                                )}

                                                                {![
                                                                    'cancelled',
                                                                    'completed',
                                                                ].includes(
                                                                    contract.status
                                                                ) && (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() =>
                                                                            cancelContract(
                                                                                contract
                                                                            )
                                                                        }
                                                                        className="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700"
                                                                    >
                                                                        <Ban className="h-4 w-4" />

                                                                        إلغاء
                                                                    </button>
                                                                )}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                );
                                            }
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {contracts.links?.length > 3 && (
                        <div className="mt-6 flex flex-wrap items-center justify-center gap-2">
                            {contracts.links.map(
                                (link, index) =>
                                    link.url ? (
                                        <Link
                                            key={index}
                                            href={link.url}
                                            preserveState
                                            preserveScroll
                                            className={`rounded-lg border px-4 py-2 text-sm font-semibold transition ${
                                                link.active
                                                    ? 'border-indigo-600 bg-indigo-600 text-white'
                                                    : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100'
                                            }`}
                                        >
                                            {getPaginationLabel(
                                                link.label
                                            )}
                                        </Link>
                                    ) : (
                                        <span
                                            key={index}
                                            className="cursor-not-allowed rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-sm text-slate-400"
                                        >
                                            {getPaginationLabel(
                                                link.label
                                            )}
                                        </span>
                                    )
                            )}
                        </div>
                    )}
                </div>
            </main>
        </>
    );
}