import { Head, Link } from '@inertiajs/react';
import {
    Building2,
    CalendarDays,
    CheckCircle2,
    Clock3,
    Eye,
    FileQuestion,
    MapPin,
    MessageSquareText,
    Phone,
    XCircle,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const inquiryStatuses = {
    pending: {
        label: 'قيد الانتظار',
        classes: 'bg-amber-100 text-amber-700',
        icon: Clock3,
    },

    new: {
        label: 'جديد',
        classes: 'bg-blue-100 text-blue-700',
        icon: Clock3,
    },

    accepted: {
        label: 'مقبول',
        classes: 'bg-emerald-100 text-emerald-700',
        icon: CheckCircle2,
    },

    rejected: {
        label: 'مرفوض',
        classes: 'bg-red-100 text-red-700',
        icon: XCircle,
    },

    converted: {
        label: 'تم تحويله إلى عقد',
        classes: 'bg-violet-100 text-violet-700',
        icon: FileQuestion,
    },
};

const purposeLabels = {
    sale: 'للبيع',
    rent: 'للإيجار',
};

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
    }).format(date);
}

function StatusBadge({ status }) {
    const data = inquiryStatuses[status] ?? {
        label: status || 'غير محدد',
        classes: 'bg-slate-100 text-slate-700',
        icon: FileQuestion,
    };

    const Icon = data.icon;

    return (
        <span
            className={`inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-bold ${data.classes}`}
        >
            <Icon className="h-4 w-4" />

            {data.label}
        </span>
    );
}

function InquiryCard({ inquiry }) {
    const property = inquiry?.property ?? {};

    const propertyName =
        property?.title ??
        property?.name ??
        property?.type ??
        'العقار غير متوفر';

    const location = [
        property?.city,
        property?.address,
    ]
        .filter(Boolean)
        .join(' - ');

    return (
        <article className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div className="border-b border-slate-100 p-6">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div className="flex items-start gap-3">
                        <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                            <FileQuestion className="h-6 w-6" />
                        </div>

                        <div>
                            <p className="text-sm font-bold text-indigo-600">
                                طلب اهتمام
                            </p>

                            <h2 className="mt-1 text-xl font-black text-slate-900">
                                الطلب #{inquiry.id}
                            </h2>
                        </div>
                    </div>

                    <StatusBadge status={inquiry.status} />
                </div>
            </div>

            <div className="space-y-5 p-6">
                <div>
                    <div className="flex items-center gap-2 text-sm text-slate-500">
                        <Building2 className="h-4 w-4" />
                        العقار
                    </div>

                    <p className="mt-1 font-black text-slate-900">
                        {propertyName}
                    </p>
                </div>

                <div>
                    <div className="flex items-center gap-2 text-sm text-slate-500">
                        <MapPin className="h-4 w-4" />
                        الموقع
                    </div>

                    <p className="mt-1 font-bold text-slate-700">
                        {location || 'غير محدد'}
                    </p>
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                    <div className="rounded-2xl bg-slate-50 p-4">
                        <div className="flex items-center gap-2 text-sm text-slate-500">
                            <Phone className="h-4 w-4" />
                            رقم التواصل
                        </div>

                        <p
                            dir="ltr"
                            className="mt-2 text-right font-bold text-slate-900"
                        >
                            {inquiry.phone || 'غير محدد'}
                        </p>
                    </div>

                    <div className="rounded-2xl bg-slate-50 p-4">
                        <div className="flex items-center gap-2 text-sm text-slate-500">
                            <CalendarDays className="h-4 w-4" />
                            تاريخ الإرسال
                        </div>

                        <p className="mt-2 font-bold text-slate-900">
                            {formatDate(inquiry.created_at)}
                        </p>
                    </div>
                </div>

                <div className="rounded-2xl bg-slate-50 p-4">
                    <div className="flex items-center gap-2 text-sm text-slate-500">
                        <MessageSquareText className="h-4 w-4" />
                        الرسالة
                    </div>

                    <p className="mt-2 line-clamp-2 text-slate-700">
                        {inquiry.message || 'لا توجد رسالة.'}
                    </p>
                </div>

                {property?.purpose && (
                    <div className="text-sm text-slate-500">
                        الغرض:{' '}
                        <span className="font-bold text-slate-900">
                            {purposeLabels[property.purpose] ??
                                property.purpose}
                        </span>
                    </div>
                )}
            </div>

            <div className="border-t border-slate-100 bg-slate-50 p-5">
                <Link
                    href={`/user/react-inquiries/${inquiry.id}`}
                    className="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white transition hover:bg-indigo-700"
                >
                    <Eye className="h-5 w-5" />

                    عرض التفاصيل
                </Link>
            </div>
        </article>
    );
}

function Pagination({ links = [] }) {
    if (!Array.isArray(links) || links.length <= 3) {
        return null;
    }

    return (
        <nav className="flex flex-wrap justify-center gap-2">
            {links.map((link, index) => {
                const label = String(link.label ?? '')
                    .replace('&laquo;', 'السابق')
                    .replace('&raquo;', 'التالي');

                if (!link.url) {
                    return (
                        <span
                            key={index}
                            className="cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-2 text-sm text-slate-400"
                            dangerouslySetInnerHTML={{
                                __html: label,
                            }}
                        />
                    );
                }

                return (
                    <Link
                        key={index}
                        href={link.url}
                        preserveScroll
                        className={`rounded-xl border px-4 py-2 text-sm font-bold ${
                            link.active
                                ? 'border-indigo-600 bg-indigo-600 text-white'
                                : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100'
                        }`}
                        dangerouslySetInnerHTML={{
                            __html: label,
                        }}
                    />
                );
            })}
        </nav>
    );
}

export default function Index({
    inquiries = {},
}) {
    const inquiryList = Array.isArray(inquiries)
        ? inquiries
        : inquiries?.data ?? [];

    const links = Array.isArray(inquiries)
        ? []
        : inquiries?.links ?? [];

    return (
        <>
            <Head title="طلباتي" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">
                    <header>
                        <p className="font-bold text-indigo-600">
                            طلبات الاهتمام
                        </p>

                        <h1 className="mt-2 text-3xl font-black text-slate-900">
                            طلباتي
                        </h1>

                        <p className="mt-2 text-slate-500">
                            تابع جميع الطلبات التي أرسلتها على العقارات.
                        </p>
                    </header>

                    {inquiryList.length === 0 ? (
                        <div className="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                                <FileQuestion className="h-8 w-8" />
                            </div>

                            <h2 className="mt-5 text-xl font-black text-slate-900">
                                لا توجد طلبات
                            </h2>

                            <p className="mt-2 text-slate-500">
                                لم ترسل أي طلب اهتمام حتى الآن.
                            </p>

                            <Link
                                href="/react-properties"
                                className="mt-6 inline-flex rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white"
                            >
                                تصفح العقارات
                            </Link>
                        </div>
                    ) : (
                        <>
                            <div className="grid gap-6 lg:grid-cols-2">
                                {inquiryList.map((inquiry) => (
                                    <InquiryCard
                                        key={inquiry.id}
                                        inquiry={inquiry}
                                    />
                                ))}
                            </div>

                            <Pagination links={links} />
                        </>
                    )}
                </div>
            </main>
        </>
    );
}