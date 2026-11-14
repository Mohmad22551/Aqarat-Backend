
 import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    Building2,
    FileText,
    MessageSquareText,
    Receipt,
} from 'lucide-react';
import Navbar from '../../Components/Navbar';

export default function Owner({
    statistics = {},
    auth = {},
}) {
    const properties = statistics.properties ?? {};
    const inquiries = statistics.inquiries ?? {};
    const contracts = statistics.contracts ?? {};
    const invoices = statistics.invoices ?? {};

    const cards = [
        {
            title: 'عقاراتي',
            description: 'إدارة العقارات المرتبطة بحسابك',
            value: properties.total ?? 0,
            href: '/owner/react-properties',
            icon: Building2,
            iconStyle: 'bg-blue-100 text-blue-700',
            details: [
                `متاح: ${properties.available ?? 0}`,
                `مباع: ${properties.sold ?? 0}`,
                `مؤجر: ${properties.rented ?? 0}`,
            ],
        },
        {
            title: 'طلبات المهتمين',
            description: 'متابعة طلبات العملاء على عقاراتك',
            value: inquiries.total ?? 0,
            href: '/react-inquiries',
            icon: MessageSquareText,
            iconStyle: 'bg-amber-100 text-amber-700',
            details: [
                `جديد: ${inquiries.new ?? 0}`,
                `مقبول: ${inquiries.accepted ?? 0}`,
                `تم تحويله: ${inquiries.converted ?? 0}`,
            ],
        },
        {
            title: 'العقود',
            description: 'عرض العقود المرتبطة بعقاراتك',
            value: contracts.total ?? 0,
            href: '/owner/react-contracts',
            icon: FileText,
            iconStyle: 'bg-emerald-100 text-emerald-700',
            details: [
                `مسودة: ${contracts.draft ?? 0}`,
                `نشط: ${contracts.active ?? 0}`,
            ],
        },
        {
            title: 'الفواتير',
            description: 'عرض المدفوعات والفواتير',
            value: invoices.total ?? 0,
            href: '/owner/react-invoices',
            icon: Receipt,
            iconStyle: 'bg-violet-100 text-violet-700',
            details: [
                `غير مدفوعة: ${invoices.unpaid ?? 0}`,
                `مدفوعة: ${invoices.paid ?? 0}`,
                `ملغاة: ${invoices.cancelled ?? 0}`,
            ],
            footer:
                `إجمالي المدفوع: ${Number(
                    invoices.paid_amount ?? 0
                ).toLocaleString('en-US')} USD`,
        },
    ];

    return (
        <>
            <Head title="لوحة صاحب العقار" />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    <section className="mb-8 overflow-hidden rounded-3xl bg-slate-900 px-6 py-8 text-white shadow-lg sm:px-10">
                        <div className="flex flex-col gap-3">
                            <span className="w-fit rounded-full bg-white/10 px-4 py-1 text-sm text-slate-200">
                                لوحة صاحب العقار
                            </span>

                            <h1 className="text-3xl font-bold sm:text-4xl">
                                أهلاً، {auth.user?.name ?? 'صاحب العقار'}
                            </h1>

                            <p className="max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                                تابع عقاراتك وطلبات المهتمين والعقود
                                والفواتير من مكان واحد.
                            </p>
                        </div>
                    </section>

                    <div className="mb-5 flex items-center justify-between">
                        <div>
                            <h2 className="text-2xl font-bold">
                                نظرة عامة
                            </h2>

                            <p className="mt-1 text-sm text-slate-500">
                                ملخص نشاط حسابك الحالي
                            </p>
                        </div>
                    </div>

                    <section className="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                        {cards.map((card) => {
                            const Icon = card.icon;

                            return (
                                <Link
                                    key={card.title}
                                    href={card.href}
                                    className="group flex min-h-72 flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg"
                                >
                                    <div className="flex items-start justify-between gap-4">
                                        <div
                                            className={`flex h-12 w-12 items-center justify-center rounded-2xl ${card.iconStyle}`}
                                        >
                                            <Icon size={24} />
                                        </div>

                                        <span className="text-4xl font-bold text-slate-900">
                                            {card.value}
                                        </span>
                                    </div>

                                    <div className="mt-6">
                                        <h3 className="text-xl font-bold">
                                            {card.title}
                                        </h3>

                                        <p className="mt-2 min-h-12 text-sm leading-6 text-slate-500">
                                            {card.description}
                                        </p>
                                    </div>

                                    <div className="mt-5 flex flex-wrap gap-2">
                                        {card.details.map((detail) => (
                                            <span
                                                key={detail}
                                                className="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600"
                                            >
                                                {detail}
                                            </span>
                                        ))}
                                    </div>

                                    {card.footer && (
                                        <p className="mt-4 text-sm font-semibold text-slate-700">
                                            {card.footer}
                                        </p>
                                    )}

                                    <div className="mt-auto flex items-center gap-2 pt-6 text-sm font-semibold text-slate-700">
                                        <span>عرض التفاصيل</span>

                                        <ArrowLeft
                                            size={17}
                                            className="transition-transform group-hover:-translate-x-1"
                                        />
                                    </div>
                                </Link>
                            );
                        })}
                    </section>
                </main>
            </div>
        </>
    );
}