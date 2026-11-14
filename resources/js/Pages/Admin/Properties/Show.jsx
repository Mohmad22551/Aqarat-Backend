import { Head, Link, router } from '@inertiajs/react';
import {
    ArrowRight,
    Bath,
    BedDouble,
    Building2,
    CheckCircle2,
    CircleDollarSign,
    Clock3,
    Layers3,
    MapPin,
    Ruler,
    UserRound,
    XCircle,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const approvalSettings = {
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

function DetailItem({ icon: Icon, title, value }) {
    return (
        <div className="rounded-xl border border-slate-200 bg-white p-4">
            <div className="flex items-center gap-3">
                <div className="rounded-xl bg-indigo-50 p-2.5 text-indigo-600">
                    <Icon className="h-5 w-5" />
                </div>

                <div>
                    <p className="text-xs text-slate-500">
                        {title}
                    </p>

                    <p className="mt-1 font-semibold text-slate-900">
                        {value ?? 'غير محدد'}
                    </p>
                </div>
            </div>
        </div>
    );
}

export default function Show({ property }) {
    const approval =
        approvalSettings[property.approval_status] ??
        approvalSettings.pending;

    const ApprovalIcon = approval.icon;

    const approveProperty = () => {
        if (!window.confirm('هل تريد الموافقة على هذا العقار؟')) {
            return;
        }

        router.patch(
            `/admin/react-properties/${property.id}/approve`,
            {},
            {
                preserveScroll: true,
            }
        );
    };

    const rejectProperty = () => {
        if (!window.confirm('هل تريد رفض هذا العقار؟')) {
            return;
        }

        router.patch(
            `/admin/react-properties/${property.id}/reject`,
            {},
            {
                preserveScroll: true,
            }
        );
    };

    return (
        <>
            <Head title={`تفاصيل العقار #${property.id}`} />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                إدارة العقارات
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                تفاصيل العقار #{property.id}
                            </h1>
                        </div>

                        <Link
                            href="/admin/react-properties"
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى العقارات
                        </Link>
                    </div>

                    <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <header className="border-b border-slate-200 bg-slate-50 p-6">
                            <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <div className="flex flex-wrap items-center gap-3">
                                        <h2 className="text-2xl font-bold text-slate-900">
                                            {property.type ?? 'عقار'}
                                        </h2>

                                        <span className="rounded-full bg-slate-200 px-3 py-1 text-sm text-slate-700">
                                            {purposeLabels[property.purpose] ??
                                                property.purpose ??
                                                'غير محدد'}
                                        </span>
                                    </div>

                                    <div className="mt-3 flex items-center gap-2 text-slate-500">
                                        <MapPin className="h-5 w-5 text-indigo-500" />

                                        <span>
                                            {property.city ?? 'غير محدد'}

                                            {property.address
                                                ? `، ${property.address}`
                                                : ''}
                                        </span>
                                    </div>
                                </div>

                                <span
                                    className={`inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold ${approval.className}`}
                                >
                                    <ApprovalIcon className="h-5 w-5" />

                                    {approval.label}
                                </span>
                            </div>
                        </header>

                        <div className="p-6">
                            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                <DetailItem
                                    icon={CircleDollarSign}
                                    title="السعر"
                                    value={`${Number(
                                        property.price ?? 0
                                    ).toLocaleString('en-US')} ${
                                        property.currency ?? ''
                                    }`}
                                />

                                <DetailItem
                                    icon={Ruler}
                                    title="المساحة"
                                    value={
                                        property.area
                                            ? `${property.area} م²`
                                            : 'غير محددة'
                                    }
                                />

                                <DetailItem
                                    icon={BedDouble}
                                    title="عدد الغرف"
                                    value={property.rooms ?? 0}
                                />

                                <DetailItem
                                    icon={Bath}
                                    title="عدد الحمامات"
                                    value={property.bathrooms ?? 0}
                                />

                                <DetailItem
                                    icon={Layers3}
                                    title="عدد الطوابق"
                                    value={property.floors ?? 0}
                                />

                                <DetailItem
                                    icon={Building2}
                                    title="حالة العقار"
                                    value={property.status ?? 'غير محددة'}
                                />
                            </div>

                            <div className="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div className="flex items-start gap-3">
                                    <UserRound className="mt-1 h-6 w-6 text-indigo-600" />

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            صاحب العقار
                                        </p>

                                        <p className="mt-1 text-lg font-bold text-slate-900">
                                            {property.user?.name ??
                                                'مالك غير معروف'}
                                        </p>

                                        <p className="mt-1 text-sm text-slate-500">
                                            {property.user?.email ?? ''}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div className="mt-6">
                                <h3 className="text-lg font-bold text-slate-900">
                                    وصف العقار
                                </h3>

                                <p className="mt-3 whitespace-pre-line rounded-2xl border border-slate-200 bg-white p-5 leading-8 text-slate-600">
                                    {property.description ||
                                        'لا يوجد وصف لهذا العقار.'}
                                </p>
                            </div>

                            <div className="mt-8 flex flex-wrap gap-3 border-t border-slate-200 pt-6">
                                {property.approval_status !==
                                    'approved' && (
                                    <button
                                        type="button"
                                        onClick={approveProperty}
                                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700"
                                    >
                                        <CheckCircle2 className="h-5 w-5" />

                                        الموافقة على العقار
                                    </button>
                                )}

                                {property.approval_status !==
                                    'rejected' && (
                                    <button
                                        type="button"
                                        onClick={rejectProperty}
                                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 font-semibold text-white transition hover:bg-red-700"
                                    >
                                        <XCircle className="h-5 w-5" />

                                        رفض العقار
                                    </button>
                                )}
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}