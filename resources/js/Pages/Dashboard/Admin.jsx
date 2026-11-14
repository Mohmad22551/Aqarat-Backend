import { Head, Link } from '@inertiajs/react';
import { getPropertyImage } from "../../utils/propertyImage";
import {
    ArrowLeft,
    Building2,
    CircleDollarSign,
    FileText,
    MessageSquareText,
    Receipt,
} from 'lucide-react';

import Navbar from '../../Components/Navbar';

export default function Admin({
    statistics = {},
    auth = {},
}) {
    const properties = statistics?.properties ?? {};
    const inquiries = statistics?.inquiries ?? {};
    const contracts = statistics?.contracts ?? {};
    const invoices = statistics?.invoices ?? {};

    const cards = [
       {
    title: 'إدارة العقارات',
    value: properties.total ?? 0,
    details:
        `قيد المراجعة: ${properties.pending ?? 0} — ` +
        `مقبولة: ${properties.approved ?? 0} — ` +
        `مرفوضة: ${properties.rejected ?? 0}`,
    href: '/admin/react-properties',
    icon: Building2,
    iconClass: 'bg-indigo-100 text-indigo-700',
},
        {
            title: 'طلبات المهتمين',
            value: inquiries.total ?? 0,
            details:
                `جديد: ${inquiries.new ?? 0} — ` +
                `مقبول: ${inquiries.accepted ?? 0}`,
            href: '/react-inquiries',
            icon: MessageSquareText,
            iconClass: 'bg-amber-100 text-amber-700',
        },
        {
            title: 'إدارة العقود',
            value: contracts.total ?? 0,
            details:
                `مسودة: ${contracts.draft ?? 0} — ` +
                `نشط: ${contracts.active ?? 0}`,
            href: '/admin/react-contracts',
            icon: FileText,
            iconClass: 'bg-emerald-100 text-emerald-700',
        },
        {
            title: 'إدارة الفواتير',
            value: invoices.total ?? 0,
            details:
                `غير مدفوعة: ${invoices.unpaid ?? 0} — ` +
                `مدفوعة: ${invoices.paid ?? 0}`,
            href: '/admin/react-invoices',
            icon: Receipt,
            iconClass: 'bg-sky-100 text-sky-700',
        },
    ];

    return (
        <>
            <Head title="لوحة تحكم المدير" />

            <Navbar user={auth.user} />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <header className="mb-8">
                        <p className="text-sm font-semibold text-indigo-600">
                            لوحة الإدارة
                        </p>

                        <h1 className="mt-1 text-3xl font-bold text-slate-900">
                            لوحة تحكم المدير
                        </h1>

                        <p className="mt-2 text-slate-500">
                            إدارة العقارات والطلبات والعقود
                            والفواتير من مكان واحد.
                        </p>
                    </header>

                    <section className="mb-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div className="flex items-center gap-4">
                                <div className="rounded-2xl bg-emerald-600 p-3 text-white">
                                    <CircleDollarSign className="h-7 w-7" />
                                </div>

                                <div>
                                    <p className="text-sm font-medium text-emerald-700">
                                        إجمالي المبالغ المدفوعة
                                    </p>

                                    <p className="mt-1 text-3xl font-bold text-emerald-900">
                                        {Number(
                                            invoices.paid_amount ?? 0
                                        ).toLocaleString('en-US')}
                                    </p>
                                </div>
                            </div>

                            <Link
                                href="/admin/react-invoices"
                                className="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"
                            >
                                عرض الفواتير
                                <ArrowLeft className="h-4 w-4" />
                            </Link>
                        </div>
                    </section>

                    <section className="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        {cards.map((card) => {
                            const Icon = card.icon;

                            return (
                                <Link
                                    key={card.title}
                                    href={card.href}
                                    className="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg"
                                >
                                    <div className="flex items-start justify-between gap-4">
                                        <div>
                                            <p className="text-sm font-medium text-slate-500">
                                                {card.title}
                                            </p>

                                            <p className="mt-3 text-4xl font-bold text-slate-900">
                                                {card.value}
                                            </p>
                                        </div>

                                        <div
                                            className={`rounded-2xl p-3 ${card.iconClass}`}
                                        >
                                            <Icon className="h-7 w-7" />
                                        </div>
                                    </div>

                                    <p className="mt-6 min-h-12 text-sm leading-6 text-slate-500">
                                        {card.details}
                                    </p>

                                    <div className="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4 text-sm font-semibold text-indigo-600">
                                        فتح الإدارة

                                        <ArrowLeft className="h-4 w-4 transition group-hover:-translate-x-1" />
                                    </div>
                                </Link>
                            );
                        })}
                    </section>
                </div>
            </main>
        </>
    );
}