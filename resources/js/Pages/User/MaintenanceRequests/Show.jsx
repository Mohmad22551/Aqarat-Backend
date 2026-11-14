import { Head, Link } from '@inertiajs/react';

import {
    AlertTriangle,
    ArrowRight,
    Building2,
    CheckCircle2,
    Clock3,
    MapPin,
    Wrench,
    XCircle,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const statusData = {
    new: {
        label: 'جديد',
        message: 'تم إرسال طلب الصيانة وهو بانتظار مراجعة المالك.',
        classes: 'bg-blue-100 text-blue-700',
        boxClasses: 'border-blue-200 bg-blue-50 text-blue-800',
        icon: Clock3,
    },

    in_progress: {
        label: 'قيد المعالجة',
        message: 'المالك بدأ معالجة طلب الصيانة.',
        classes: 'bg-amber-100 text-amber-700',
        boxClasses: 'border-amber-200 bg-amber-50 text-amber-800',
        icon: Wrench,
    },

    completed: {
        label: 'تمت الصيانة',
        message: 'تم الانتهاء من عملية الصيانة بنجاح.',
        classes: 'bg-emerald-100 text-emerald-700',
        boxClasses:
            'border-emerald-200 bg-emerald-50 text-emerald-800',
        icon: CheckCircle2,
    },

    rejected: {
        label: 'مرفوض',
        message: 'تم رفض طلب الصيانة من قبل المالك.',
        classes: 'bg-red-100 text-red-700',
        boxClasses: 'border-red-200 bg-red-50 text-red-800',
        icon: XCircle,
    },
};

export default function Show({
    maintenance = {},
}) {
    const property = maintenance.property ?? {};

    const currentStatus =
        statusData[maintenance.status] ??
        statusData.new;

    const StatusIcon = currentStatus.icon;

    const isUrgent =
        maintenance.priority === 'urgent';

    return (
        <>
            <Head
                title={`طلب الصيانة #${maintenance.id}`}
            />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-4xl px-4">
                    <Link
                        href="/user/react-maintenance"
                        className="mb-6 inline-flex items-center gap-2 font-bold text-indigo-600 transition hover:text-indigo-800"
                    >
                        <ArrowRight size={18} />

                        العودة إلى طلبات الصيانة
                    </Link>

                    {/* رسالة حالة الطلب */}
                    <div
                        className={`mb-6 rounded-2xl border p-5 ${currentStatus.boxClasses}`}
                    >
                        <div className="flex items-start gap-3">
                            <StatusIcon
                                size={24}
                                className="mt-0.5 shrink-0"
                            />

                            <div>
                                <p className="text-lg font-bold">
                                    {currentStatus.label}
                                </p>

                                <p className="mt-1 font-semibold">
                                    {currentStatus.message}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                        <div className="mb-7 flex flex-wrap items-center justify-between gap-4">

                            <div className="flex items-center gap-3">
                                <Wrench className="text-indigo-600" />

                                <h1 className="text-2xl font-bold">
                                    طلب الصيانة #{maintenance.id}
                                </h1>
                            </div>

                            <div className="flex flex-wrap gap-2">

                                {/* حالة الطلب */}
                                <span
                                    className={`inline-flex items-center gap-2 rounded-full px-4 py-2 font-bold ${currentStatus.classes}`}
                                >
                                    <StatusIcon size={17} />

                                    {currentStatus.label}
                                </span>

                                {/* الأولوية */}
                                <span
                                    className={`inline-flex items-center gap-2 rounded-full px-4 py-2 font-bold ${
                                        isUrgent
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-slate-100 text-slate-700'
                                    }`}
                                >
                                    {isUrgent && (
                                        <AlertTriangle
                                            size={17}
                                        />
                                    )}

                                    {isUrgent
                                        ? 'عاجل'
                                        : 'عادي'}
                                </span>
                            </div>
                        </div>

                        <div className="space-y-6">

                            <div>
                                <p className="text-sm font-bold text-slate-500">
                                    المشكلة
                                </p>

                                <p className="mt-2 rounded-xl bg-slate-50 p-4 font-semibold">
                                    {maintenance.problem ??
                                        'غير محددة'}
                                </p>
                            </div>

                            <div>
                                <p className="flex items-center gap-2 text-sm font-bold text-slate-500">
                                    <MapPin size={16} />

                                    مكان الصيانة
                                </p>

                                <p className="mt-2 font-bold">
                                    {maintenance.maintenance_location ??
                                        'غير محدد'}
                                </p>
                            </div>

                            <div>
                                <p className="flex items-center gap-2 text-sm font-bold text-slate-500">
                                    <Building2 size={16} />

                                    العقار
                                </p>

                                <p className="mt-2 font-bold">
                                    {property.type ?? 'غير محدد'}

                                    {' - '}

                                    {property.city ?? 'غير محدد'}

                                    {' - '}

                                    {property.address ?? 'غير محدد'}
                                </p>
                            </div>

                            <div>
                                <p className="text-sm font-bold text-slate-500">
                                    حالة الطلب الحالية
                                </p>

                                <div className="mt-2">
                                    <span
                                        className={`inline-flex items-center gap-2 rounded-full px-4 py-2 font-bold ${currentStatus.classes}`}
                                    >
                                        <StatusIcon size={18} />

                                        {currentStatus.label}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}