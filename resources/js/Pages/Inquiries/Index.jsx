import { Head, Link, router } from '@inertiajs/react';
import {
    Building2,
    Check,
    ChevronLeft,
    ChevronRight,
    Clock,
    FileText,
    Mail,
    MapPin,
    MessageSquareText,
    Phone,
    User,
    X,
} from 'lucide-react';
import { useState } from 'react';
import Navbar from '../../Components/Navbar';

export default function Index({
    inquiries = {},
    auth = {},
}) {
    const inquiryList = inquiries.data ?? [];
    const [processingId, setProcessingId] = useState(null);

    const statusData = {
        new: {
            label: 'جديد',
            className: 'bg-blue-100 text-blue-700',
            icon: Clock,
        },
        accepted: {
            label: 'مقبول',
            className: 'bg-emerald-100 text-emerald-700',
            icon: Check,
        },
        rejected: {
            label: 'مرفوض',
            className: 'bg-red-100 text-red-700',
            icon: X,
        },
        converted: {
            label: 'تم تحويله إلى عقد',
            className: 'bg-violet-100 text-violet-700',
            icon: FileText,
        },
    };

    function updateInquiry(inquiryId, action) {
        setProcessingId(inquiryId);

        router.patch(
            `/inquiries/${inquiryId}/${action}`,
            {},
            {
                preserveScroll: true,
                onFinish: () => setProcessingId(null),
            }
        );
    }

    return (
        <>
            <Head title="طلبات المهتمين" />

            <div className="min-h-screen bg-slate-50 text-slate-900">
                <Navbar user={auth.user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    <header className="mb-8">
                        <div className="mb-2 flex items-center gap-2 text-sm font-semibold text-blue-700">
                            <MessageSquareText size={18} />
                            <span>إدارة الطلبات</span>
                        </div>

                        <h1 className="text-3xl font-bold">
                            طلبات المهتمين
                        </h1>

                        <p className="mt-2 text-slate-500">
                            متابعة طلبات العملاء الواردة على العقارات.
                        </p>
                    </header>

                    <section className="mb-6 rounded-2xl border border-slate-200 bg-white px-6 py-5 shadow-sm">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-slate-500">
                                    إجمالي الطلبات
                                </p>

                                <p className="mt-1 text-3xl font-bold">
                                    {inquiries.total ??
                                        inquiryList.length}
                                </p>
                            </div>

                            <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                                <MessageSquareText size={28} />
                            </div>
                        </div>
                    </section>

                    {inquiryList.length === 0 ? (
                        <section className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <MessageSquareText size={30} />
                            </div>

                            <h2 className="mt-5 text-xl font-bold">
                                لا توجد طلبات
                            </h2>

                            <p className="mt-2 text-slate-500">
                                لم تصل أي طلبات اهتمام حتى الآن.
                            </p>
                        </section>
                    ) : (
                        <section className="grid gap-6 lg:grid-cols-2">
                            {inquiryList.map((inquiry) => {
                                const status =
                                    statusData[inquiry.status] ??
                                    statusData.new;

                                const StatusIcon = status.icon;
                                const property = inquiry.property;
                                const sender =
                                    inquiry.sender ??
                                    inquiry.user;

                                const isProcessing =
                                    processingId === inquiry.id;

                                return (
                                    <article
                                        key={inquiry.id}
                                        className="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-lg"
                                    >
                                        <div className="flex flex-wrap items-start justify-between gap-4">
                                            <div>
                                                <p className="text-sm font-semibold text-blue-700">
                                                    الطلب رقم {inquiry.id}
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
                                                    inquiry.property_id}
                                            </p>

                                            <p className="mt-2 flex items-center gap-2 text-sm text-slate-500">
                                                <MapPin size={17} />

                                                {property?.city ??
                                                    'غير محدد'}
                                                {' — '}
                                                {property?.address ??
                                                    'غير محدد'}
                                            </p>

                                            {property?.price != null && (
                                                <p className="mt-2 text-sm font-semibold text-slate-700">
                                                    السعر:{' '}
                                                    {Number(
                                                        property.price
                                                    ).toLocaleString(
                                                        'en-US'
                                                    )}{' '}
                                                    {property.currency ??
                                                        'USD'}
                                                </p>
                                            )}
                                        </div>

                                        <div className="mt-5 grid gap-3 sm:grid-cols-2">
                                            <div className="rounded-xl border border-slate-200 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <User size={16} />
                                                    اسم المهتم
                                                </p>

                                                <p className="mt-2 font-semibold">
                                                    {sender?.name ??
                                                        'غير محدد'}
                                                </p>
                                            </div>

                                            <div className="rounded-xl border border-slate-200 p-4">
                                                <p className="flex items-center gap-2 text-xs text-slate-500">
                                                    <Mail size={16} />
                                                    البريد الإلكتروني
                                                </p>

                                                <p className="mt-2 break-all text-sm font-semibold">
                                                    {sender?.email ??
                                                        'غير محدد'}
                                                </p>
                                            </div>
                                        </div>

                                        <div className="mt-3 rounded-xl border border-slate-200 p-4">
                                            <p className="flex items-center gap-2 text-xs text-slate-500">
                                                <Phone size={16} />
                                                رقم الهاتف
                                            </p>

                                            <p className="mt-2 font-semibold">
                                                {inquiry.phone ??
                                                    'غير محدد'}
                                            </p>
                                        </div>

                                        <div className="mt-3 rounded-xl border border-slate-200 p-4">
                                            <p className="flex items-center gap-2 text-xs text-slate-500">
                                                <MessageSquareText
                                                    size={16}
                                                />
                                                الرسالة
                                            </p>

                                            <p className="mt-2 whitespace-pre-line leading-7 text-slate-700">
                                                {inquiry.message ??
                                                    'لا توجد رسالة.'}
                                            </p>
                                        </div>

                                        <div className="mt-auto flex flex-wrap gap-3 pt-6">
                                            {inquiry.status === 'new' && (
                                                <>
                                                    <button
                                                        type="button"
                                                        disabled={
                                                            isProcessing
                                                        }
                                                        onClick={() =>
                                                            updateInquiry(
                                                                inquiry.id,
                                                                'accept'
                                                            )
                                                        }
                                                        className="flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                                                    >
                                                        <Check size={18} />
                                                        قبول
                                                    </button>

                                                    <button
                                                        type="button"
                                                        disabled={
                                                            isProcessing
                                                        }
                                                        onClick={() =>
                                                            updateInquiry(
                                                                inquiry.id,
                                                                'reject'
                                                            )
                                                        }
                                                        className="flex flex-1 items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 disabled:cursor-not-allowed disabled:opacity-50"
                                                    >
                                                        <X size={18} />
                                                        رفض
                                                    </button>
                                                </>
                                            )}

                                            {auth.user?.role === 'admin' &&
                                                inquiry.status ===
                                                    'accepted' && (
                                                  <Link
    href={`/admin/react-contracts/create?inquiry_id=${inquiry.id}`}
    className="rounded-xl bg-emerald-600 px-4 py-2 font-bold text-white"
>
    تحويل إلى عقد
</Link>
                                                )}

                                            {property?.id && (
                                                <Link
                                                    href={`/react-properties/${property.id}`}
                                                    className="flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                                >
                                                    <Building2 size={18} />
                                                    عرض العقار
                                                </Link>
                                            )}
                                        </div>
                                    </article>
                                );
                            })}
                        </section>
                    )}

                    {(inquiries.prev_page_url ||
                        inquiries.next_page_url) && (
                        <nav className="mt-8 flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            {inquiries.prev_page_url ? (
                                <Link
                                    href={inquiries.prev_page_url}
                                    className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-100"
                                >
                                    <ChevronRight size={18} />
                                    الصفحة السابقة
                                </Link>
                            ) : (
                                <span />
                            )}

                            <span className="text-sm text-slate-500">
                                الصفحة {inquiries.current_page ?? 1}{' '}
                                من {inquiries.last_page ?? 1}
                            </span>

                            {inquiries.next_page_url ? (
                                <Link
                                    href={inquiries.next_page_url}
                                    className="flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-100"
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