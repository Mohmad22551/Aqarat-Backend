import { Head, Link } from '@inertiajs/react';
import {
    Building2,
    CalendarDays,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Clock3,
    Eye,
    FileText,
    MapPin,
    User,
    XCircle,
} from 'lucide-react';
import Navbar from '../../../Components/Navbar';

export default function Index({
    contracts = {},
    auth = {},
}) {
    const contractList = contracts.data ?? [];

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
            <Head title="عقود عقاراتي" />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
                >
                  <header className="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <div className="mb-2 flex items-center gap-2 text-sm font-semibold text-emerald-700">
            <FileText size={18} />
            <span>إدارة العقود</span>
        </div>

        <h1 className="text-3xl font-bold">
            عقود عقاراتي
        </h1>

        <p className="mt-2 text-slate-500">
            عرض العقود المرتبطة بعقاراتك ومتابعة حالتها.
        </p>
    </div>

    <Link
        href="/owner/react-contracts/create"
        className="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white shadow-sm transition hover:bg-indigo-700"
    >
        + إنشاء عقد مبدئي
    </Link>
</header>

                    <section className="mb-6 rounded-2xl border border-slate-200 bg-white px-6 py-5 shadow-sm">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-slate-500">
                                    إجمالي العقود
                                </p>

                                <p className="mt-1 text-3xl font-bold">
                                    {contracts.total ??
                                        contractList.length}
                                </p>
                            </div>

                            <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                                <FileText size={28} />
                            </div>
                        </div>
                    </section>

                    {contractList.length === 0 ? (
                        <section className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <FileText size={30} />
                            </div>

                            <h2 className="mt-5 text-xl font-bold">
                                لا توجد عقود
                            </h2>

                            <p className="mt-2 text-slate-500">
                                لا توجد عقود مرتبطة بعقاراتك حالياً.
                            </p>
                        </section>
                    ) : (
                        <section className="grid gap-6 lg:grid-cols-2">
                            {contractList.map((contract) => {
                                const status =
                                    statusData[contract.status] ??
                                    statusData.draft;

                                const StatusIcon = status.icon;
                                const property = contract.property;
                                const customer = contract.user;

                                return (
                                    <article
                                        key={contract.id}
                                        className="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        <div className="flex flex-wrap items-start justify-between gap-4">
                                            <div>
                                                <p className="text-sm font-semibold text-emerald-700">
                                                    العقد رقم {contract.id}
                                                </p>

                                                <h2 className="mt-2 text-xl font-bold">
                                                    {property?.type ??
                                                        'عقار'}
                                                </h2>
                                            </div>

                                            <span
                                                className={`flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold ${status.className}`}
                                            >
                                                <StatusIcon size={14} />
                                                {status.label}
                                            </span>
                                        </div>

                                        <div className="mt-5 rounded-2xl bg-slate-50 p-4">
                                            <p className="flex items-center gap-2 font-semibold text-slate-800">
                                                <Building2
                                                    size={18}
                                                    className="text-slate-500"
                                                />

                                                العقار رقم{' '}
                                                {property?.id ??
                                                    contract.property_id}
                                            </p>

                                            <p className="mt-2 flex items-center gap-2 text-sm text-slate-500">
                                                <MapPin size={17} />

                                                {property?.city ??
                                                    'غير محدد'}
                                                {' — '}
                                                {property?.address ??
                                                    'غير محدد'}
                                            </p>

                                            <span className="mt-3 inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                                {purposeLabels[
                                                    property?.purpose
                                                ] ??
                                                    property?.purpose ??
                                                    'غير محدد'}
                                            </span>
                                        </div>

                                        <div className="mt-5 grid gap-3 sm:grid-cols-2">
                                            <div className="rounded-xl border border-slate-200 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <User size={16} />
                                                    العميل
                                                </p>

                                                <p className="mt-2 font-semibold">
                                                    {customer?.name ??
                                                        'غير محدد'}
                                                </p>

                                                <p className="mt-1 break-all text-xs text-slate-500">
                                                    {customer?.email ?? ''}
                                                </p>
                                            </div>

                                            <div className="rounded-xl border border-slate-200 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <CalendarDays size={16} />
                                                    مدة العقد
                                                </p>

                                                <p className="mt-2 text-sm font-semibold">
                                                    {formatDate(
                                                        contract.start_date
                                                    )}
                                                </p>

                                                <p className="mt-1 text-xs text-slate-500">
                                                    إلى{' '}
                                                    {formatDate(
                                                        contract.end_date
                                                    )}
                                                </p>
                                            </div>
                                        </div>

                                        <div className="mt-auto pt-6">
                                            <Link
                                                href={`/owner/react-contracts/${contract.id}`}
                                                className="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-700"
                                            >
                                                <Eye size={18} />
                                                <span>عرض تفاصيل العقد</span>
                                            </Link>
                                        </div>
                                    </article>
                                );
                            })}
                        </section>
                    )}

                    {(contracts.prev_page_url ||
                        contracts.next_page_url) && (
                            <nav className="mt-8 flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                {contracts.prev_page_url ? (
                                    <Link
                                        href={contracts.prev_page_url}
                                        className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold transition hover:bg-slate-100"
                                    >
                                        <ChevronRight size={18} />
                                        الصفحة السابقة
                                    </Link>
                                ) : (
                                    <span />
                                )}

                                <span className="text-sm text-slate-500">
                                    الصفحة {contracts.current_page ?? 1} من{' '}
                                    {contracts.last_page ?? 1}
                                </span>

                                {contracts.next_page_url ? (
                                    <Link
                                        href={contracts.next_page_url}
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