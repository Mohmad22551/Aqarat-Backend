import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    Bell,
    CheckCheck,
    ExternalLink,
    Trash2,
} from 'lucide-react';

import Navbar from '../../Components/Navbar';

function formatDate(value) {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    return new Intl.DateTimeFormat('ar-SY', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
    }).format(date);
}

const typeLabels = {
    inquiry: 'طلب اهتمام',
    inquiry_status: 'طلب اهتمام',
    property: 'عقار',
    maintenance: 'صيانة',
    contract: 'عقد',
    invoice: 'فاتورة',
    general: 'إشعار',
};

export default function Index({
    notifications,
    counts = {},
}) {
    const { flash = {} } = usePage().props;

    const items =
        notifications?.data ?? [];

    const openNotification = (id) => {
        router.post(
            `/notifications/${id}/read`
        );
    };

    const markAllAsRead = () => {
        router.post(
            '/notifications/read-all',
            {},
            {
                preserveScroll: true,
            }
        );
    };

    const deleteNotification = (id) => {
        router.delete(
            `/notifications/${id}`,
            {
                preserveScroll: true,
            }
        );
    };

    const clearRead = () => {
        if (
            !window.confirm(
                'هل تريد حذف جميع الإشعارات المقروءة؟'
            )
        ) {
            return;
        }

        router.delete(
            '/notifications/clear-read',
            {
                preserveScroll: true,
            }
        );
    };

    return (
        <>
            <Head title="الإشعارات" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

                    <header className="mb-7 rounded-3xl bg-gradient-to-l from-indigo-700 to-violet-600 p-7 text-white shadow-lg">
                        <div className="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                            <div className="flex items-center gap-4">
                                <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15">
                                    <Bell className="h-7 w-7" />
                                </div>

                                <div>
                                    <p className="text-sm text-indigo-100">
                                        مركز التنبيهات
                                    </p>

                                    <h1 className="mt-1 text-3xl font-bold">
                                        الإشعارات
                                    </h1>

                                    <p className="mt-2 text-indigo-100">
                                        تابع آخر التحديثات المتعلقة بحسابك.
                                    </p>
                                </div>
                            </div>

                            <div className="flex gap-3">
                                <div className="rounded-2xl bg-white/15 px-5 py-3 text-center">
                                    <p className="text-xs text-indigo-100">
                                        غير مقروء
                                    </p>

                                    <p className="text-2xl font-bold">
                                        {counts?.unread ?? 0}
                                    </p>
                                </div>

                                <div className="rounded-2xl bg-white/15 px-5 py-3 text-center">
                                    <p className="text-xs text-indigo-100">
                                        الإجمالي
                                    </p>

                                    <p className="text-2xl font-bold">
                                        {counts?.total ?? 0}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </header>

                    {flash?.success && (
                        <div className="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 font-semibold text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    <div className="mb-6 flex flex-wrap gap-3">
                        {(counts?.unread ?? 0) > 0 && (
                            <button
                                type="button"
                                onClick={markAllAsRead}
                                className="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white transition hover:bg-indigo-700"
                            >
                                <CheckCheck className="h-5 w-5" />
                                قراءة الكل
                            </button>
                        )}

                        {(counts?.total ?? 0) >
                            (counts?.unread ?? 0) && (
                            <button
                                type="button"
                                onClick={clearRead}
                                className="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 font-bold text-slate-700 transition hover:bg-slate-100"
                            >
                                <Trash2 className="h-5 w-5" />
                                حذف المقروءة
                            </button>
                        )}
                    </div>

                    {items.length === 0 ? (
                        <div className="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center">
                            <Bell className="mx-auto h-14 w-14 text-slate-300" />

                            <h2 className="mt-5 text-xl font-bold text-slate-900">
                                لا توجد إشعارات
                            </h2>

                            <p className="mt-2 text-slate-500">
                                عندما يحدث تحديث جديد سيظهر هنا.
                            </p>
                        </div>
                    ) : (
                        <div className="space-y-4">
                            {items.map((notification) => {
                                const unread =
                                    !notification.read_at;

                                return (
                                    <article
                                        key={notification.id}
                                        className={`rounded-2xl border p-5 shadow-sm transition ${
                                            unread
                                                ? 'border-indigo-200 bg-indigo-50/70'
                                                : 'border-slate-200 bg-white'
                                        }`}
                                    >
                                        <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                                            <div className="flex gap-4">
                                                <div
                                                    className={`flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ${
                                                        unread
                                                            ? 'bg-indigo-600 text-white'
                                                            : 'bg-slate-100 text-slate-500'
                                                    }`}
                                                >
                                                    <Bell className="h-5 w-5" />
                                                </div>

                                                <div>
                                                    <div className="flex flex-wrap items-center gap-2">
                                                        <span className="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">
                                                            {typeLabels[
                                                                notification.type
                                                            ] ??
                                                                'إشعار'}
                                                        </span>

                                                        {unread && (
                                                            <span className="rounded-full bg-indigo-600 px-2.5 py-1 text-xs font-bold text-white">
                                                                جديد
                                                            </span>
                                                        )}
                                                    </div>

                                                    <h2 className="mt-3 text-lg font-bold text-slate-900">
                                                        {
                                                            notification.title
                                                        }
                                                    </h2>

                                                    <p className="mt-2 leading-7 text-slate-600">
                                                        {
                                                            notification.message
                                                        }
                                                    </p>

                                                    <p className="mt-3 text-xs text-slate-400">
                                                        {formatDate(
                                                            notification.created_at
                                                        )}
                                                    </p>
                                                </div>
                                            </div>

                                            <div className="flex shrink-0 gap-2">
                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        openNotification(
                                                            notification.id
                                                        )
                                                    }
                                                    className="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700"
                                                >
                                                    <ExternalLink className="h-4 w-4" />
                                                    فتح
                                                </button>

                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        deleteNotification(
                                                            notification.id
                                                        )
                                                    }
                                                    title="حذف"
                                                    className="inline-flex items-center justify-center rounded-xl border border-red-200 bg-white p-2.5 text-red-600 transition hover:bg-red-50"
                                                >
                                                    <Trash2 className="h-4 w-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </article>
                                );
                            })}
                        </div>
                    )}

                    {notifications?.links?.length > 3 && (
                        <nav className="mt-10 flex flex-wrap justify-center gap-2">
                            {notifications.links.map(
                                (link, index) => (
                                    <Link
                                        key={index}
                                        href={link.url ?? '#'}
                                        preserveScroll
                                        className={`rounded-xl border px-4 py-2 text-sm font-bold ${
                                            link.active
                                                ? 'border-indigo-600 bg-indigo-600 text-white'
                                                : 'border-slate-300 bg-white text-slate-600'
                                        } ${
                                            !link.url
                                                ? 'pointer-events-none opacity-40'
                                                : ''
                                        }`}
                                        dangerouslySetInnerHTML={{
                                            __html: link.label,
                                        }}
                                    />
                                )
                            )}
                        </nav>
                    )}
                </div>
            </main>
        </>
    );
}