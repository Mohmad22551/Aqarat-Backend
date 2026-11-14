import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    Bath,
    BedDouble,
    Building2,
    ChevronLeft,
    ChevronRight,
    CircleCheck,
    Clock,
    DollarSign,
    Eye,
    FileText,
    MapPin,
    Pencil,
    Plus,
    Ruler,
    XCircle,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Index({
    properties = {},
    auth = {},
}) {
    const { flash = {} } = usePage().props;
    const propertyList = properties.data ?? [];
    const deleteProperty = (propertyId) => {
        if (
            !window.confirm(
                'هل أنت متأكد من حذف هذا العقار؟'
            )
        ) {
            return;
        }

        router.delete(
            `/owner/react-properties/${propertyId}`,
            {
                preserveScroll: true,
            }
        );
    };
    const approvalData = {
        pending: {
            label: 'بانتظار الموافقة',
            className: 'bg-amber-100 text-amber-700',
            icon: Clock,
        },
        approved: {
            label: 'مقبول',
            className: 'bg-emerald-100 text-emerald-700',
            icon: CircleCheck,
        },
        rejected: {
            label: 'مرفوض',
            className: 'bg-red-100 text-red-700',
            icon: XCircle,
        },
    };

    const statusClasses = {
        متاح: 'bg-emerald-100 text-emerald-700',
        مباع: 'bg-red-100 text-red-700',
        مؤجر: 'bg-blue-100 text-blue-700',
    };

    const purposeLabels = {
        sale: 'للبيع',
        rent: 'للإيجار',
    };

    return (
        <>
            <Head title="عقاراتي" />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                
                    dir="rtl"
                    className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    {flash?.error && (
    <div className="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 font-semibold text-red-700">
        {flash.error}
    </div>
)}

{flash?.success && (
    <div className="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 font-semibold text-emerald-700">
        {flash.success}
    </div>
)}
                    <header className="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div className="mb-2 flex items-center gap-2 text-sm font-semibold text-blue-700">
                                <Building2 size={18} />
                                <span>إدارة العقارات</span>
                            </div>

                            <h1 className="text-3xl font-bold text-slate-900">
                                عقاراتي
                            </h1>

                            <p className="mt-2 text-slate-500">
                                إدارة العقارات المرتبطة بحسابك ومتابعة
                                حالتها.
                            </p>
                        </div>

                        <a
                            href="/add-new-property"
                            className="flex w-fit items-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700"
                        >
                            <Plus size={19} />
                            <span>إضافة عقار</span>
                        </a>
                    </header>

                    <section className="mb-6 rounded-2xl border border-slate-200 bg-white px-6 py-5 shadow-sm">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-slate-500">
                                    إجمالي العقارات
                                </p>

                                <p className="mt-1 text-3xl font-bold">
                                    {properties.total ??
                                        propertyList.length}
                                </p>
                            </div>

                            <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                                <Building2 size={28} />
                            </div>
                        </div>
                    </section>

                    {propertyList.length === 0 ? (
                        <section className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <Building2 size={30} />
                            </div>

                            <h2 className="mt-5 text-xl font-bold">
                                لا توجد عقارات
                            </h2>

                            <p className="mt-2 text-slate-500">
                                لم تتم إضافة أي عقار إلى حسابك حتى الآن.
                            </p>
                        </section>
                    ) : (
                        <section className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                            {propertyList.map((property) => {
                                const approval =
                                    approvalData[
                                    property.approval_status
                                    ] ?? approvalData.pending;

                                const ApprovalIcon = approval.icon;

                                return (
                                    <article
                                        key={property.id}
                                        className="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        <div className="flex items-start justify-between gap-4 border-b border-slate-100 p-6">
                                            <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-700">
                                                <Building2 size={24} />
                                            </div>

                                            <div className="flex flex-wrap justify-end gap-2">
                                                <span
                                                    className={`rounded-full px-3 py-1 text-xs font-semibold ${statusClasses[
                                                        property
                                                            .status
                                                        ] ??
                                                        'bg-slate-100 text-slate-700'
                                                        }`}
                                                >
                                                    {property.status}
                                                </span>

                                                <span
                                                    className={`flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold ${approval.className}`}
                                                >
                                                    <ApprovalIcon
                                                        size={14}
                                                    />

                                                    {approval.label}
                                                </span>
                                            </div>
                                        </div>

                                        <div className="flex flex-1 flex-col p-6">
                                            <div>
                                                <p className="text-sm font-semibold text-blue-700">
                                                    العقار رقم{' '}
                                                    {property.id}
                                                </p>

                                                <h2 className="mt-2 text-xl font-bold text-slate-900">
                                                    {property.type ??
                                                        'عقار'}
                                                </h2>

                                                <p className="mt-2 flex items-center gap-2 text-sm text-slate-500">
                                                    <MapPin size={17} />

                                                    <span>
                                                        {property.city ??
                                                            'غير محدد'}
                                                        {' — '}
                                                        {property.address ??
                                                            'غير محدد'}
                                                    </span>
                                                </p>
                                            </div>

                                            <div className="mt-6 grid grid-cols-2 gap-3">
                                                <div className="rounded-xl bg-slate-50 p-3">
                                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                                        <DollarSign
                                                            size={15}
                                                        />
                                                        السعر
                                                    </p>

                                                    <p className="mt-1 font-bold text-slate-900">
                                                        {Number(
                                                            property.price ??
                                                            0
                                                        ).toLocaleString(
                                                            'en-US'
                                                        )}{' '}
                                                        {property.currency ??
                                                            'USD'}
                                                    </p>
                                                </div>

                                                <div className="rounded-xl bg-slate-50 p-3">
                                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                                        <Ruler
                                                            size={15}
                                                        />
                                                        المساحة
                                                    </p>

                                                    <p className="mt-1 font-bold text-slate-900">
                                                        {property.area ??
                                                            0}{' '}
                                                        م²
                                                    </p>
                                                </div>

                                                <div className="rounded-xl bg-slate-50 p-3">
                                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                                        <BedDouble
                                                            size={15}
                                                        />
                                                        الغرف
                                                    </p>

                                                    <p className="mt-1 font-bold text-slate-900">
                                                        {property.rooms ??
                                                            0}
                                                    </p>
                                                </div>

                                                <div className="rounded-xl bg-slate-50 p-3">
                                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                                        <Bath
                                                            size={15}
                                                        />
                                                        الحمامات
                                                    </p>

                                                    <p className="mt-1 font-bold text-slate-900">
                                                        {property.bathrooms ??
                                                            0}
                                                    </p>
                                                </div>
                                            </div>

                                            <div className="mt-5">
                                                <span className="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                                    {purposeLabels[
                                                        property.purpose
                                                    ] ??
                                                        property.purpose ??
                                                        'غير محدد'}
                                                </span>
                                            </div>

                                            <div className="mt-auto flex flex-wrap gap-3 pt-6">
                                                {property.approval_status ===
                                                    'approved' && (
                                                        <Link
                                                            href={`/react-properties/${property.id}`}
                                                            className="flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700"
                                                        >
                                                            <Eye size={17} />
                                                            <span>عرض</span>
                                                        </Link>
                                                    )}

                                                <Link
                                                    href={`/owner/react-properties/${property.id}/edit`}
                                                    className="flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                                >
                                                    <Pencil size={17} />
                                                    <span>تعديل</span>
                                                </Link>
                                                {property.has_contract ? (
                                                    <div className="flex flex-1 items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-700">
                                                        <FileText size={17} />
                                                        <span>مرتبط بعقد</span>
                                                    </div>
                                                ) : (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            deleteProperty(
                                                                property.id
                                                            )
                                                        }
                                                        className="flex flex-1 items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700"
                                                    >
                                                        حذف العقار
                                                    </button>
                                                )}
                                            </div>
                                        </div>
                                    </article>
                                );
                            })}
                        </section>
                    )}

                    {(properties.prev_page_url ||
                        properties.next_page_url) && (
                            <nav className="mt-8 flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                {properties.prev_page_url ? (
                                    <Link
                                        href={properties.prev_page_url}
                                        className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                    >
                                        <ChevronRight size={18} />
                                        <span>الصفحة السابقة</span>
                                    </Link>
                                ) : (
                                    <span />
                                )}

                                <span className="text-sm text-slate-500">
                                    الصفحة {properties.current_page ?? 1}{' '}
                                    من {properties.last_page ?? 1}
                                </span>

                                {properties.next_page_url ? (
                                    <Link
                                        href={properties.next_page_url}
                                        className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                    >
                                        <span>الصفحة التالية</span>
                                        <ChevronLeft size={18} />
                                    </Link>
                                ) : (
                                    <span />
                                )}
                            </nav>
                        )}
                </main>
            </div>
        </>
    );
}