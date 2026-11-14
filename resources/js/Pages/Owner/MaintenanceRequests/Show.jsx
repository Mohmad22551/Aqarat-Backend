import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    AlertTriangle,
    ArrowRight,
    Building2,
    CalendarDays,
    CheckCircle2,
    Clock3,
    Mail,
    MapPin,
    User,
    Wrench,
    XCircle,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';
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
        hour: 'numeric',
        minute: '2-digit',
    }).format(date);
}

const statusData = {
    new: {
        label: 'جديد',
        classes: 'bg-blue-100 text-blue-700',
        icon: Clock3,
    },

    in_progress: {
        label: 'قيد المعالجة',
        classes: 'bg-amber-100 text-amber-700',
        icon: Wrench,
    },

    completed: {
        label: 'تمت الصيانة',
        classes: 'bg-emerald-100 text-emerald-700',
        icon: CheckCircle2,
    },

    rejected: {
        label: 'مرفوض',
        classes: 'bg-red-100 text-red-700',
        icon: XCircle,
    },
};

export default function Show({
    maintenance = {},
}) {
    const { flash = {} } = usePage().props;

    const property =
        maintenance?.property ?? {};

    const customer =
        maintenance?.user ?? {};

    const isUrgent =
        maintenance?.priority === 'urgent';

    const currentStatus =
        statusData[maintenance?.status] ??
        statusData.new;

    const StatusIcon =
        currentStatus.icon;

    const changeStatus = (
        status,
        confirmationMessage = null
    ) => {
        if (
            confirmationMessage &&
            !window.confirm(confirmationMessage)
        ) {
            return;
        }

        router.patch(
            `/owner/react-maintenance/${maintenance.id}/status`,
            {
                status,
            },
            {
                preserveScroll: true,
            }
        );
    };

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
                <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

                    <Link
                        href="/owner/react-maintenance"
                        className="mb-6 inline-flex items-center gap-2 font-bold text-indigo-600 transition hover:text-indigo-800"
                    >
                        <ArrowRight size={18} />

                        العودة إلى طلبات الصيانة
                    </Link>

                    {flash?.success && (
                        <div className="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 font-bold text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    {flash?.error && (
                        <div className="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 font-bold text-red-700">
                            {flash.error}
                        </div>
                    )}

                    <header className="mb-6 overflow-hidden rounded-3xl bg-slate-900 px-7 py-8 text-white shadow-lg">
                        <div className="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                            <div className="flex items-center gap-4">
                                <div className="rounded-2xl bg-white/10 p-4">
                                    <Wrench size={30} />
                                </div>

                                <div>
                                    <p className="text-sm text-slate-300">
                                        تفاصيل طلب الصيانة
                                    </p>

                                    <h1 className="mt-1 text-3xl font-bold">
                                        طلب #{maintenance.id}
                                    </h1>
                                </div>
                            </div>

                            <div className="flex flex-wrap items-center gap-3">

                                <span
                                    className={`inline-flex items-center gap-2 rounded-full px-4 py-2 font-bold ${
                                        isUrgent
                                            ? 'bg-red-500 text-white'
                                            : 'bg-white/10 text-white'
                                    }`}
                                >
                                    {isUrgent && (
                                        <AlertTriangle
                                            size={18}
                                        />
                                    )}

                                    {isUrgent
                                        ? 'عاجل'
                                        : 'عادي'}
                                </span>

                                <span
                                    className={`inline-flex items-center gap-2 rounded-full px-4 py-2 font-bold ${currentStatus.classes}`}
                                >
                                    <StatusIcon
                                        size={18}
                                    />

                                    {currentStatus.label}
                                </span>
                            </div>
                        </div>
                    </header>

                    {/* إجراءات المالك */}
                    <section className="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 className="mb-4 text-xl font-bold text-slate-900">
                            معالجة طلب الصيانة
                        </h2>

                        {maintenance.status === 'new' && (
                            <div className="flex flex-wrap gap-3">

                                <button
                                    type="button"
                                    onClick={() =>
                                        changeStatus(
                                            'in_progress'
                                        )
                                    }
                                    className="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-3 font-bold text-white transition hover:bg-amber-600"
                                >
                                    <Wrench size={18} />

                                    بدء المعالجة
                                </button>

                                <button
                                    type="button"
                                    onClick={() =>
                                        changeStatus(
                                            'rejected',
                                            'هل تريد رفض طلب الصيانة؟'
                                        )
                                    }
                                    className="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-3 font-bold text-white transition hover:bg-red-700"
                                >
                                    <XCircle size={18} />

                                    رفض الطلب
                                </button>
                            </div>
                        )}

                        {maintenance.status ===
                            'in_progress' && (
                            <div className="flex flex-wrap gap-3">

                                <button
                                    type="button"
                                    onClick={() =>
                                        changeStatus(
                                            'completed',
                                            'هل تمت الصيانة بالفعل؟'
                                        )
                                    }
                                    className="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 font-bold text-white transition hover:bg-emerald-700"
                                >
                                    <CheckCircle2
                                        size={18}
                                    />

                                    تمت الصيانة
                                </button>

                                <button
                                    type="button"
                                    onClick={() =>
                                        changeStatus(
                                            'rejected',
                                            'هل تريد رفض طلب الصيانة؟'
                                        )
                                    }
                                    className="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-3 font-bold text-white transition hover:bg-red-700"
                                >
                                    <XCircle size={18} />

                                    رفض الطلب
                                </button>
                            </div>
                        )}

                        {maintenance.status ===
                            'completed' && (
                            <div className="rounded-2xl bg-emerald-50 p-4 font-bold text-emerald-700">
                                تم الانتهاء من هذا الطلب
                                وتسجيل الصيانة كمكتملة.
                            </div>
                        )}

                        {maintenance.status ===
                            'rejected' && (
                            <div className="rounded-2xl bg-red-50 p-4 font-bold text-red-700">
                                تم رفض طلب الصيانة.
                            </div>
                        )}
                    </section>

                    <div className="grid gap-6 lg:grid-cols-3">

                        <section className="space-y-6 lg:col-span-2">

                            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="mb-5 flex items-center gap-3">
                                    <Wrench className="text-indigo-600" />

                                    <h2 className="text-xl font-bold text-slate-900">
                                        المشكلة
                                    </h2>
                                </div>

                                <div className="rounded-2xl bg-slate-50 p-5 leading-8 text-slate-700">
                                    {maintenance.problem ??
                                        'لم يتم تحديد المشكلة.'}
                                </div>
                            </div>

                            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="mb-5 flex items-center gap-3">
                                    <MapPin className="text-indigo-600" />

                                    <h2 className="text-xl font-bold">
                                        مكان الصيانة
                                    </h2>
                                </div>

                                <p className="text-lg font-bold text-slate-800">
                                    {maintenance.maintenance_location ??
                                        'غير محدد'}
                                </p>
                            </div>

                            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="mb-5 flex items-center gap-3">
                                    <Building2 className="text-indigo-600" />

                                    <h2 className="text-xl font-bold">
                                        العقار
                                    </h2>
                                </div>

                                <div className="grid gap-4 sm:grid-cols-2">

                                    <div className="rounded-xl bg-slate-50 p-4">
                                        <p className="text-sm text-slate-500">
                                            نوع العقار
                                        </p>

                                        <p className="mt-1 font-bold">
                                            {property.type ??
                                                'غير محدد'}
                                        </p>
                                    </div>

                                    <div className="rounded-xl bg-slate-50 p-4">
                                        <p className="text-sm text-slate-500">
                                            المدينة
                                        </p>

                                        <p className="mt-1 font-bold">
                                            {property.city ??
                                                'غير محدد'}
                                        </p>
                                    </div>

                                    <div className="rounded-xl bg-slate-50 p-4 sm:col-span-2">
                                        <p className="text-sm text-slate-500">
                                            العنوان
                                        </p>

                                        <p className="mt-1 font-bold">
                                            {property.address ??
                                                'غير محدد'}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <aside className="space-y-6">

                            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div className="mb-5 flex items-center gap-3">
                                    <User className="text-indigo-600" />

                                    <h2 className="text-xl font-bold">
                                        مقدم الطلب
                                    </h2>
                                </div>

                                <div className="space-y-4">

                                    <div>
                                        <p className="text-sm text-slate-500">
                                            الاسم
                                        </p>

                                        <p className="mt-1 font-bold">
                                            {customer.name ??
                                                'غير محدد'}
                                        </p>
                                    </div>

                                    <div>
                                        <p className="flex items-center gap-2 text-sm text-slate-500">
                                            <Mail size={15} />

                                            البريد الإلكتروني
                                        </p>

                                        <p className="mt-1 break-all font-bold">
                                            {customer.email ??
                                                'غير محدد'}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p className="flex items-center gap-2 text-sm font-semibold text-slate-500">
                                    <CalendarDays
                                        size={16}
                                    />

                                    تاريخ إرسال الطلب
                                </p>

                                <p className="mt-3 font-bold text-slate-800">
                                    {formatDate(
                                        maintenance.created_at
                                    )}
                                </p>
                            </div>

                            <div
                                className={`rounded-3xl border p-6 ${
                                    isUrgent
                                        ? 'border-red-200 bg-red-50'
                                        : 'border-slate-200 bg-white'
                                }`}
                            >
                                <p className="text-sm font-semibold text-slate-500">
                                    الأولوية
                                </p>

                                <p
                                    className={`mt-2 text-xl font-bold ${
                                        isUrgent
                                            ? 'text-red-700'
                                            : 'text-slate-800'
                                    }`}
                                >
                                    {isUrgent
                                        ? 'عاجل'
                                        : 'عادي'}
                                </p>
                            </div>

                            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p className="text-sm font-semibold text-slate-500">
                                    حالة الطلب
                                </p>

                                <div className="mt-3">
                                    <span
                                        className={`inline-flex items-center gap-2 rounded-full px-4 py-2 font-bold ${currentStatus.classes}`}
                                    >
                                        <StatusIcon
                                            size={18}
                                        />

                                        {
                                            currentStatus.label
                                        }
                                    </span>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </main>
        </>
    );
}