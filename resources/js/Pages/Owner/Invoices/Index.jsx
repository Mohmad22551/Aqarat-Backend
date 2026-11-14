import { Head, Link } from '@inertiajs/react';
import {
    Banknote,
    Building2,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Clock3,
    Eye,
    FileText,
    Receipt,
    User,
    XCircle,
} from 'lucide-react';
import Navbar from '../../../Components/Navbar';

export default function Index({
    invoices = {},
    auth = {},
}) {
    const invoiceList = invoices.data ?? [];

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
        cancelled: {
            label: 'ملغاة',
            className: 'bg-red-100 text-red-700',
            icon: XCircle,
        },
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
            <Head title="فواتير عقاراتي" />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    <header className="mb-8">
                        <div className="mb-2 flex items-center gap-2 text-sm font-semibold text-violet-700">
                            <Receipt size={18} />
                            <span>إدارة الفواتير</span>
                        </div>

                        <h1 className="text-3xl font-bold">
                            فواتير عقاراتي
                        </h1>

                        <p className="mt-2 text-slate-500">
                            متابعة الفواتير المرتبطة بعقود عقاراتك.
                        </p>
                    </header>

                    <section className="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-slate-500">
                                    إجمالي الفواتير
                                </p>

                                <p className="mt-1 text-3xl font-bold">
                                    {invoices.total ??
                                        invoiceList.length}
                                </p>
                            </div>

                            <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">
                                <Receipt size={28} />
                            </div>
                        </div>
                    </section>

                    {invoiceList.length === 0 ? (
                        <section className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <Receipt size={30} />
                            </div>

                            <h2 className="mt-5 text-xl font-bold">
                                لا توجد فواتير
                            </h2>

                            <p className="mt-2 text-slate-500">
                                لا توجد فواتير مرتبطة بعقاراتك حالياً.
                            </p>
                        </section>
                    ) : (
                        <section className="grid gap-6 lg:grid-cols-2">
                            {invoiceList.map((invoice) => {
                                const status =
                                    statusData[invoice.status] ??
                                    statusData.unpaid;

                                const StatusIcon = status.icon;
                                const contract =
                                    invoice.contract ?? {};
                                const property =
                                    contract.property ?? {};
                                const customer =
                                    contract.user ?? {};

                                return (
                                    <article
                                        key={invoice.id}
                                        className="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        <div className="flex flex-wrap items-start justify-between gap-4">
                                            <div>
                                                <p className="text-sm font-semibold text-violet-700">
                                                    الفاتورة رقم{' '}
                                                    {invoice.id}
                                                </p>

                                                <h2 className="mt-2 text-3xl font-bold">
                                                    {Number(
                                                        invoice.amount ??
                                                            0
                                                    ).toLocaleString(
                                                        'en-US'
                                                    )}{' '}
                                                    {property.currency ??
                                                        'USD'}
                                                </h2>
                                            </div>

                                            <span
                                                className={`flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold ${status.className}`}
                                            >
                                                <StatusIcon size={14} />
                                                {status.label}
                                            </span>
                                        </div>

                                        <div className="mt-5 grid gap-3 sm:grid-cols-2">
                                            <div className="rounded-xl bg-slate-50 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <FileText size={15} />
                                                    رقم العقد
                                                </p>

                                                <p className="mt-2 font-bold">
                                                    {invoice.contract_id ??
                                                        'غير محدد'}
                                                </p>
                                            </div>

                                            <div className="rounded-xl bg-slate-50 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <Banknote size={15} />
                                                    تاريخ الدفع
                                                </p>

                                                <p className="mt-2 font-bold">
                                                    {formatDate(
                                                        invoice.payment_date
                                                    )}
                                                </p>
                                            </div>

                                            <div className="rounded-xl bg-slate-50 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <Building2 size={15} />
                                                    العقار
                                                </p>

                                                <p className="mt-2 font-bold">
                                                    {property.type ??
                                                        'غير محدد'}
                                                </p>
                                            </div>

                                            <div className="rounded-xl bg-slate-50 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <User size={15} />
                                                    العميل
                                                </p>

                                                <p className="mt-2 font-bold">
                                                    {customer.name ??
                                                        'غير محدد'}
                                                </p>
                                            </div>
                                        </div>

                                        <Link
                                            href={`/owner/react-invoices/${invoice.id}`}
                                            className="mt-6 flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700"
                                        >
                                            <Eye size={18} />
                                            <span>
                                                عرض تفاصيل الفاتورة
                                            </span>
                                        </Link>
                                    </article>
                                );
                            })}
                        </section>
                    )}

                    {(invoices.prev_page_url ||
                        invoices.next_page_url) && (
                        <nav className="mt-8 flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            {invoices.prev_page_url ? (
                                <Link
                                    href={invoices.prev_page_url}
                                    className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold transition hover:bg-slate-100"
                                >
                                    <ChevronRight size={18} />
                                    الصفحة السابقة
                                </Link>
                            ) : (
                                <span />
                            )}

                            <span className="text-sm text-slate-500">
                                الصفحة {invoices.current_page ?? 1} من{' '}
                                {invoices.last_page ?? 1}
                            </span>

                            {invoices.next_page_url ? (
                                <Link
                                    href={invoices.next_page_url}
                                    className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold transition hover:bg-slate-100"
                                >
                                    الصفحة التالية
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