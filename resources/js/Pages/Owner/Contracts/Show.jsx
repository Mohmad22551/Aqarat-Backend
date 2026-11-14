import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    Send,
    Pencil,
    ArrowRight,
    Building2,
    CalendarDays,
    CheckCircle2,
    CircleDollarSign,
    Clock3,
    FileText,
    Mail,
    MapPin,
    Printer,
    User,
    XCircle,
} from 'lucide-react';
import Navbar from '../../../Components/Navbar';

export default function Show({

    contract = {},
    auth = {},
}) {
    const statusData = {
        pending: {
            label: 'بانتظار موافقة الإدارة',
            className: 'bg-blue-100 text-blue-700',
            icon: Clock3,
        },

        rejected: {
            label: 'مرفوض من الإدارة',
            className: 'bg-red-100 text-red-700',
            icon: XCircle,
        },
        draft: {
            label: 'مسودة',
            className: 'bg-amber-100 text-amber-700',
            icon: Clock3,
        },
        active: {
            label: 'نشط',
            className: 'bg-emerald-100 text-emerald-700',
            icon: CheckCircle2,
        },
        completed: {
            label: 'مكتمل',
            className: 'bg-blue-100 text-blue-700',
            icon: CheckCircle2,
        },
        expired: {
            label: 'منتهي',
            className: 'bg-slate-200 text-slate-700',
            icon: Clock3,
        },
        cancelled: {
            label: 'ملغي',
            className: 'bg-red-100 text-red-700',
            icon: XCircle,
        },
    };

    const purposeLabels = {
        sale: 'بيع',
        rent: 'إيجار',
    };


    const status =
        statusData[contract.status] ?? statusData.draft;

    const StatusIcon = status.icon;
    const property = contract.property ?? {};
    const customer = contract.user ?? {};
    const { flash = {} } = usePage().props;

    const canEdit = [
        'draft',
        'rejected',
    ].includes(contract.status);

    const canSubmit = [
        'draft',
        'rejected',
    ].includes(contract.status);

    const submitForApproval = () => {
        if (
            !window.confirm(
                'هل تريد إرسال العقد إلى الإدارة للمراجعة؟ بعد الإرسال لن تتمكن من تعديله حتى تتم مراجعته.'
            )
        ) {
            return;
        }

        router.patch(
            `/owner/react-contracts/${contract.id}/submit`,
            {},
            {
                preserveScroll: true,
            }
        );
    };

    function formatDate(value) {
        if (!value) {
            return 'غير محدد';
        }

        const date = String(value).split('T')[0];
        const [year, month, day] = date.split('-');

        return `${day}/${month}/${year}`;
    }

    return (
        <>
            <Head title={`العقد رقم ${contract.id}`} />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                
                    dir="rtl"
                    className="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    <div className="mb-6 flex flex-wrap items-center justify-between gap-4">
                        <Link
                            href="/owner/react-contracts"
                            className="flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight size={18} />
                            <span>الرجوع إلى العقود</span>
                        </Link>

                        <div className="flex flex-wrap gap-3">
                            {canEdit && (
                                <Link
                                    href={`/owner/react-contracts/${contract.id}/edit`}
                                    className="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-sm font-bold text-indigo-700 transition hover:bg-indigo-100"
                                >
                                    <Pencil size={18} />
                                    تعديل العقد
                                </Link>
                            )}

                            {canSubmit && (
                                <button
                                    type="button"
                                    onClick={submitForApproval}
                                    className="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700"
                                >
                                    <Send size={18} />
                                    إرسال للإدارة
                                </button>
                            )}

                            <a
                                href={`/owner/react-contracts/${contract.id}/print`}
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700"
                            >
                                <Printer size={18} />
                                طباعة العقد
                            </a>
                        </div>
                    </div>
                    <header className="mb-6 overflow-hidden rounded-3xl bg-slate-900 px-6 py-8 text-white shadow-lg sm:px-10">
                        <div className="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div className="mb-3 flex items-center gap-2 text-slate-300">
                                    <FileText size={20} />
                                    <span>تفاصيل العقد</span>
                                </div>

                                <h1 className="text-3xl font-bold">
                                    العقد رقم {contract.id}
                                </h1>

                                <p className="mt-3 text-sm text-slate-300">
                                    بيانات العقد والعقار والعميل
                                    المرتبطين به.
                                </p>
                            </div>

                            <span
                                className={`flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold ${status.className}`}
                            >
                                <StatusIcon size={17} />
                                {status.label}
                            </span>
                        </div>
                    </header>

                    <div className="grid gap-6 lg:grid-cols-2">
                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-5 flex items-center gap-3">
                                <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                                    <Building2 size={22} />
                                </div>

                                <div>
                                    <h2 className="text-xl font-bold">
                                        بيانات العقار
                                    </h2>

                                    <p className="text-sm text-slate-500">
                                        العقار المرتبط بالعقد
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-4">
                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="text-xs text-slate-500">
                                        رقم العقار
                                    </p>

                                    <p className="mt-1 font-bold">
                                        {property.id ??
                                            contract.property_id ??
                                            'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="text-xs text-slate-500">
                                        النوع
                                    </p>

                                    <p className="mt-1 font-bold">
                                        {property.type ?? 'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                        <MapPin size={15} />
                                        الموقع
                                    </p>

                                    <p className="mt-1 font-bold">
                                        {property.city ?? 'غير محدد'}
                                        {' — '}
                                        {property.address ?? 'غير محدد'}
                                    </p>
                                </div>

                                <div className="flex flex-wrap gap-2">
                                    <span className="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {purposeLabels[property.purpose] ??
                                            property.purpose ??
                                            'غير محدد'}
                                    </span>

                                    <span className="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                        حالة العقار:{' '}
                                        {property.status ?? 'غير محدد'}
                                    </span>
                                </div>
                            </div>
                        </section>

                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-5 flex items-center gap-3">
                                <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-violet-700">
                                    <User size={22} />
                                </div>

                                <div>
                                    <h2 className="text-xl font-bold">
                                        بيانات العميل
                                    </h2>

                                    <p className="text-sm text-slate-500">
                                        صاحب العقد
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-4">
                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                        <User size={15} />
                                        الاسم
                                    </p>

                                    <p className="mt-1 font-bold">
                                        {customer.name ?? 'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                        <Mail size={15} />
                                        البريد الإلكتروني
                                    </p>

                                    <p className="mt-1 break-all font-bold">
                                        {customer.email ?? 'غير محدد'}
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    <section className="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="mb-5 flex items-center gap-3">
                            <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                <CalendarDays size={22} />
                            </div>

                            <div>
                                <h2 className="text-xl font-bold">
                                    مدة العقد
                                </h2>

                                <p className="text-sm text-slate-500">
                                    تاريخ بداية وانتهاء العقد
                                </p>
                            </div>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="rounded-xl bg-slate-50 p-4">
                                <p className="text-xs text-slate-500">
                                    تاريخ البداية
                                </p>

                                <p className="mt-2 text-lg font-bold">
                                    {formatDate(contract.start_date)}
                                </p>
                            </div>

                            <div className="rounded-xl bg-slate-50 p-4">
                                <p className="text-xs text-slate-500">
                                    تاريخ الانتهاء
                                </p>

                                <p className="mt-2 text-lg font-bold">
                                    {formatDate(contract.end_date)}
                                </p>
                            </div>
                        </div>
                    </section>

                    <div className="mt-6 grid gap-6 lg:grid-cols-2">
                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-4 flex items-center gap-3">
                                <FileText
                                    size={21}
                                    className="text-blue-700"
                                />

                                <h2 className="text-xl font-bold">
                                    تفاصيل العقد
                                </h2>
                            </div>

                            <p className="whitespace-pre-line leading-8 text-slate-700">
                                {contract.rental_details ||
                                    'لا توجد تفاصيل إضافية.'}
                            </p>
                        </section>

                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-4 flex items-center gap-3">
                                <CircleDollarSign
                                    size={21}
                                    className="text-emerald-700"
                                />

                                <h2 className="text-xl font-bold">
                                    الشروط المالية
                                </h2>
                            </div>

                            <p className="whitespace-pre-line leading-8 text-slate-700">
                                {contract.financial_terms ||
                                    'لا توجد شروط مالية إضافية.'}
                            </p>
                        </section>
                    </div>
                </main>
            </div>
        </>
    );
}