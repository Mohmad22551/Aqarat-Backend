import { Head, Link,router } from '@inertiajs/react';
import {
    ArrowRight,
    Building2,
    CalendarDays,
    Mail,
    MapPin,
    MessageSquareText,
    Phone,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

const statuses = {
    new: {
        label: 'جديد',
        classes: 'bg-blue-100 text-blue-700',
    },
    accepted: {
        label: 'مقبول',
        classes: 'bg-emerald-100 text-emerald-700',
    },
    converted: {
        label: 'تم تحويله إلى عقد',
        classes: 'bg-violet-100 text-violet-700',
    },
    rejected: {
        label: 'مرفوض',
        classes: 'bg-red-100 text-red-700',
    },
};

function formatDate(value) {
    if (!value) {
        return 'غير محدد';
    }

    return new Intl.DateTimeFormat('ar-SY', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    }).format(new Date(value));
}

function Info({ icon: Icon, label, value }) {
    return (
        <div className="rounded-2xl bg-slate-50 p-5">
            <div className="flex items-center gap-2 text-sm font-bold text-slate-500">
                <Icon className="h-4 w-4" />
                {label}
            </div>

            <p className="mt-2 font-black text-slate-900">
                {value || 'غير محدد'}
            </p>
        </div>
    );
}

export default function Show({
    inquiry,
}) {
    const property = inquiry?.property ?? {};
    const images = Array.isArray(property?.images)
    ? property.images
    : [];
    const deleteInquiry = () => {
    const confirmed = window.confirm(
        'هل أنت متأكد من حذف طلب الاهتمام؟'
    );

    if (!confirmed) {
        return;
    }

    router.delete(
        `/user/react-inquiries/${inquiry.id}`
    );
};

const firstImage = images[0] ?? null;

const rawImagePath =
    property?.main_image_path ??
    firstImage?.image_path ??
    firstImage?.path ??
    firstImage?.url ??
    firstImage?.image_url ??
    null;

const imageUrl = rawImagePath
    ? rawImagePath.startsWith('http') ||
      rawImagePath.startsWith('/storage/')
        ? rawImagePath
        : `/storage/${rawImagePath.replace(/^\/+/, '')}`
    : null;

    const status = statuses[inquiry?.status] ?? {
        label: inquiry?.status ?? 'غير محدد',
        classes: 'bg-slate-100 text-slate-700',
    };

    return (
        <>
            <Head title={`الطلب #${inquiry?.id}`} />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl space-y-7 px-4">
                    <Link
                        href="/user/react-inquiries"
                        className="inline-flex items-center gap-2 font-bold text-indigo-600"
                    >
                        <ArrowRight className="h-4 w-4" />
                        العودة إلى طلباتي
                    </Link>

                    <header className="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                        <div className="flex items-center justify-between gap-5">
                            <div>
                                <p className="font-bold text-indigo-600">
                                    تفاصيل طلب الاهتمام
                                </p>

                                <h1 className="mt-2 text-3xl font-black">
                                    الطلب #{inquiry?.id}
                                </h1>
                            </div>

                            <span
                                className={`rounded-full px-4 py-2 font-bold ${status.classes}`}
                            >
                                {status.label}
                            </span>
                        </div>

                        <div className="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <Info
                                icon={CalendarDays}
                                label="تاريخ الإرسال"
                                value={inquiry?.created_at
    ? new Date(inquiry.created_at).toLocaleDateString("ar-SY")
    : "غير محدد"}
                            />

                            <Info
                                icon={CalendarDays}
                                label="آخر تحديث"
                                value={formatDate(inquiry?.updated_at)}
                            />

                            <Info
                                icon={Phone}
                                label="رقم التواصل"
                                value={inquiry?.phone || "غير محدد"}
                            />

                            <Info
                                icon={Mail}
                                label="البريد الإلكتروني"
                                value={inquiry?.user?.email || "غير محدد"}
                            />
                        </div>
                    </header>

                    <section className="grid gap-7 lg:grid-cols-2">
                        <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            {imageUrl && (
    <div className="mb-6 overflow-hidden rounded-2xl">
        <img
            src={imageUrl}
            alt={property?.type || 'صورة العقار'}
            className="h-72 w-full object-cover"
        />
    </div>
)}
                            <h2 className="text-xl font-black">
                                معلومات العقار
                            </h2>

                            <div className="mt-5 space-y-4">
                                <Info
                                    icon={Building2}
                                    label="نوع العقار"
                                    value={property?.type}
                                />

                                <Info
                                    icon={MapPin}
                                    label="الموقع"
                                    value={[
                                        property?.city,
                                        property?.address,
                                    ]
                                        .filter(Boolean)
                                        .join(' - ')}
                                />

                                {property?.id && (
                                    <Link
                                        href={`/react-properties/${property.id}`}
                                        className="block rounded-xl bg-slate-900 px-5 py-3 text-center font-bold text-white"
                                    >
                                        عرض العقار
                                    </Link>
                                )}
                                {!['accepted', 'converted'].includes(inquiry?.status) && (
    <button
        type="button"
        onClick={deleteInquiry}
        className="rounded-xl bg-red-600 px-5 py-3 font-bold text-white transition hover:bg-red-700"
    >
        حذف الطلب
    </button>
)}
                            </div>
                        </div>

                        <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="flex items-center gap-3">
                                <MessageSquareText className="h-6 w-6 text-indigo-600" />

                                <h2 className="text-xl font-black">
                                    رسالة الطلب
                                </h2>
                            </div>

                            <p className="mt-5 whitespace-pre-line rounded-2xl bg-slate-50 p-5 leading-8 text-slate-700">
                                {inquiry?.message ||
                                    'لم تتم إضافة رسالة.'}
                            </p>
                            
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}