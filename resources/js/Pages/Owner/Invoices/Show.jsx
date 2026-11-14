import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import {
    ArrowRight,
    Banknote,
    Building2,
    CheckCircle2,
    Clock3,
    FileText,
    Mail,
    MapPin,
    Receipt,
    User,
} from 'lucide-react';
import Navbar from '../../../Components/Navbar';

export default function Show({
    invoice = {},
    auth = {},
}) {
    const { flash = {} } = usePage().props;

    const [processing, setProcessing] = useState(false);

    const isUnpaid = invoice?.status === 'unpaid';
    const isPaid = invoice?.status === 'paid';

    const confirmPayment = () => {
        if (
            !window.confirm(
                `هل تؤكد أنك استلمت قيمة الفاتورة رقم #${invoice.id}؟`
            )
        ) {
            return;
        }

        router.patch(
            `/owner/react-invoices/${invoice.id}/pay`,
            {},
            {
                preserveScroll: true,

                onStart: () => {
                    setProcessing(true);
                },

                onFinish: () => {
                    setProcessing(false);
                },
            }
        );
    };

    const statusData = {
        unpaid: {
            label: 'غير مدفوعة',
            className: 'bg-amber-100 text-amber-700',
            icon: Clock3,
        },

        paid: {
            label: 'مدفوعة',
            className: 'bg-emerald-100 text-emerald-700',
            icon: CheckCircle2,
        },
    };

    const contractStatusLabels = {
        draft: 'مسودة',
        pending: 'بانتظار المراجعة',
        active: 'نشط',
        rejected: 'مرفوض',
        completed: 'مكتمل',
        expired: 'منتهي',
        cancelled: 'ملغي',
    };

    const status =
        statusData[invoice.status] ?? statusData.unpaid;

    const StatusIcon = status.icon;

    const contract = invoice.contract ?? {};
    const property = contract.property ?? {};
    const customer = contract.user ?? {};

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
            <Head title={`الفاتورة رقم ${invoice.id}`} />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    {flash?.success && (
                        <div className="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 font-medium text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    {flash?.error && (
                        <div className="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4 font-medium text-red-700">
                            {flash.error}
                        </div>
                    )}

                    <Link
                        href="/owner/react-invoices"
                        className="mb-6 inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        <ArrowRight size={18} />
                        <span>الرجوع إلى الفواتير</span>
                    </Link>

                    <header className="overflow-hidden rounded-3xl bg-slate-900 p-8 text-white shadow-lg">
                        <div className="flex flex-wrap items-center justify-between gap-6">
                            <div>
                                <p className="flex items-center gap-2 text-slate-300">
                                    <Receipt size={19} />
                                    تفاصيل الفاتورة
                                </p>

                                <h1 className="mt-3 text-3xl font-bold">
                                    الفاتورة رقم {invoice.id}
                                </h1>

                                <p className="mt-4 text-4xl font-bold">
                                    {Number(
                                        invoice.amount ?? 0
                                    ).toLocaleString('en-US')}{' '}
                                    {property.currency ?? 'USD'}
                                </p>
                            </div>

                            <span
                                className={`flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold ${status.className}`}
                            >
                                <StatusIcon size={17} />
                                {status.label}
                            </span>
                        </div>
                    </header>

                    <section className="mt-6 grid gap-6 sm:grid-cols-2">
                        <InfoCard
                            icon={Banknote}
                            title="تاريخ الدفع"
                            value={
                                isPaid
                                    ? formatDate(invoice.payment_date)
                                    : 'لم يتم الدفع بعد'
                            }
                        />

                        <InfoCard
                            icon={FileText}
                            title="رقم العقد"
                            value={
                                invoice.contract_id ??
                                'غير محدد'
                            }
                        />

                        <InfoCard
                            icon={FileText}
                            title="حالة العقد"
                            value={
                                contractStatusLabels[
                                    contract.status
                                ] ??
                                contract.status ??
                                'غير محدد'
                            }
                        />

                        <InfoCard
                            icon={Building2}
                            title="نوع العقار"
                            value={
                                property.type ??
                                'غير محدد'
                            }
                        />
                    </section>

                    <div className="mt-6 grid gap-6 lg:grid-cols-2">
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
                                        العقار المرتبط بالفاتورة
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
                                        {property.type ??
                                            'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                        <MapPin size={15} />
                                        الموقع
                                    </p>

                                    <p className="mt-1 font-bold">
                                        {property.city ??
                                            'غير محدد'}
                                        {' — '}
                                        {property.address ??
                                            'غير محدد'}
                                    </p>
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
                                        العميل المرتبط بالعقد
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
                                        {customer.name ??
                                            'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-xl bg-slate-50 p-4">
                                    <p className="flex items-center gap-2 text-xs text-slate-500">
                                        <Mail size={15} />
                                        البريد الإلكتروني
                                    </p>

                                    <p className="mt-1 break-all font-bold">
                                        {customer.email ??
                                            'غير محدد'}
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    <section className="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 className="text-xl font-bold">
                                    إجراءات الفاتورة
                                </h2>

                                <p className="mt-1 text-sm text-slate-500">
                                    يمكنك تأكيد استلام قيمة الفاتورة عندما يقوم العميل بالدفع.
                                </p>
                            </div>

                            <div className="flex flex-wrap gap-3">
                                {isUnpaid && (
                                    <button
                                        type="button"
                                        onClick={confirmPayment}
                                        disabled={processing}
                                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 font-bold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                                    >
                                        <CheckCircle2 size={18} />

                                        {processing
                                            ? 'جاري تأكيد الدفع...'
                                            : 'تأكيد استلام الدفع'}
                                    </button>
                                )}

                                {isPaid && (
                                    <div className="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 font-bold text-emerald-700">
                                        <CheckCircle2 size={18} />
                                        تم استلام قيمة الفاتورة
                                    </div>
                                )}
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </>
    );
}

function InfoCard({
    icon: Icon,
    title,
    value,
}) {
    return (
        <article className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p className="flex items-center gap-2 text-sm text-slate-500">
                <Icon size={18} />
                {title}
            </p>

            <p className="mt-3 text-xl font-bold">
                {value}
            </p>
        </article>
    );
}