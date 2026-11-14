import {
    Head,
    Link,
} from '@inertiajs/react';

import {
    ArrowLeft,
    CalendarDays,
    FileText,
    MapPin,
    ReceiptText,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const contractStatuses = {
    draft: {
        label: 'مسودة',
        classes:
            'bg-slate-100 text-slate-700 ring-slate-600/20',
    },

    active: {
        label: 'نشط',
        classes:
            'bg-emerald-100 text-emerald-700 ring-emerald-600/20',
    },

    completed: {
        label: 'مكتمل',
        classes:
            'bg-blue-100 text-blue-700 ring-blue-600/20',
    },

    expired: {
        label: 'منتهي',
        classes:
            'bg-amber-100 text-amber-700 ring-amber-600/20',
    },

    cancelled: {
        label: 'ملغى',
        classes:
            'bg-red-100 text-red-700 ring-red-600/20',
    },

    pending: {
        label: 'قيد الانتظار',
        classes:
            'bg-violet-100 text-violet-700 ring-violet-600/20',
    },

    approved: {
        label: 'معتمد',
        classes:
            'bg-indigo-100 text-indigo-700 ring-indigo-600/20',
    },
};

const propertyPurposes = {
    rent: 'إيجار',
    sale: 'بيع',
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

function getPropertyName(property) {
    if (!property) {
        return 'العقار غير متوفر';
    }

    return (
        property.title ??
        property.name ??
        property.type ??
        `العقار #${property.id ?? ''}`
    );
}

function getPropertyAddress(property) {
    if (!property) {
        return 'العنوان غير متوفر';
    }

    return [
        property.city,
        property.address,
    ]
        .filter(Boolean)
        .join(' - ') || 'العنوان غير متوفر';
}

function EmptyContracts() {
    return (
        <div className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                <FileText className="h-8 w-8" />
            </div>

            <h2 className="mt-5 text-xl font-bold text-slate-900">
                لا توجد عقود
            </h2>

            <p className="mx-auto mt-2 max-w-md text-slate-500">
                لم تتم إضافة أي عقود مرتبطة بحسابك حتى الآن.
            </p>

            <Link
                href="/properties"
                className="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white transition hover:bg-indigo-700"
            >
                تصفح العقارات
            </Link>
        </div>
    );
}

function ContractCard({ contract }) {
    const property = contract?.property ?? {};

    const status =
        contractStatuses[contract.status] ?? {
            label:
                contract.status ??
                'غير محدد',

            classes:
                'bg-slate-100 text-slate-700 ring-slate-600/20',
        };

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
                                العقد #{contract.id}
                            </h2>

                            <p className="mt-1 text-sm text-slate-500">
                                {getPropertyName(property)}
                            </p>
                        </div>
                    </div>

                    <span
                        className={`inline-flex w-fit items-center rounded-full px-3 py-1.5 text-sm font-bold ring-1 ring-inset ${status.classes}`}
                    >
                        {status.label}
                    </span>
                </div>
            </div>

            <div className="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4">
                <ContractInfo
                    icon={MapPin}
                    label="موقع العقار"
                    value={getPropertyAddress(property)}
                />

                <ContractInfo
                    icon={FileText}
                    label="نوع العملية"
                    value={
                        propertyPurposes[
                            property.purpose
                        ] ??
                        property.purpose ??
                        'غير محدد'
                    }
                />

                <ContractInfo
                    icon={CalendarDays}
                    label="بداية العقد"
                    value={formatDate(
                        contract.start_date
                    )}
                />

                <ContractInfo
                    icon={CalendarDays}
                    label="نهاية العقد"
                    value={formatDate(
                        contract.end_date
                    )}
                />
            </div>

            <div className="flex flex-col gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p className="text-sm text-slate-500">
                    حالة العقار:{' '}
                    <span className="font-semibold text-slate-700">
                        {property.status ??
                            'غير محددة'}
                    </span>
                </p>

                <Link
                    href={`/user/react-contracts/${contract.id}`}
                    className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    عرض تفاصيل العقد

                    <ArrowLeft className="h-4 w-4" />
                </Link>
            </div>
        </article>
    );
}

function ContractInfo({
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
    contracts,
}) {
    const contractList =
        contracts?.data ?? [];

    return (
        <>
            <Head title="عقودي" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">
                    <header className="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                حساب المستخدم
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                عقودي
                            </h1>

                            <p className="mt-2 text-slate-500">
                                يمكنك مشاهدة العقود المرتبطة
                                بحسابك وحالتها وتفاصيلها.
                            </p>
                        </div>

                        <div className="rounded-2xl bg-indigo-50 px-6 py-4 text-center">
                            <p className="text-sm font-medium text-indigo-600">
                                إجمالي العقود
                            </p>

                            <p className="mt-1 text-3xl font-bold text-indigo-900">
                                {contracts?.total ?? 0}
                            </p>
                        </div>
                    </header>

                    {contractList.length === 0 ? (
                        <EmptyContracts />
                    ) : (
                        <>
                            <div className="space-y-5">
                                {contractList.map(
                                    (contract) => (
                                        <ContractCard
                                            key={
                                                contract.id
                                            }
                                            contract={
                                                contract
                                            }
                                        />
                                    )
                                )}
                            </div>

                            <Pagination
                                links={
                                    contracts?.links ??
                                    []
                                }
                            />
                        </>
                    )}
                </div>
            </main>
        </>
    );
}