import { Link, usePage } from '@inertiajs/react';

import {
    Heart,
    Bell,
    Building2,
    BarChart3,
    FileText,
    LayoutDashboard,
    LogIn,
    LogOut,
    MessageSquareText,
    Receipt,
    UserPlus,
    Wrench,
} from 'lucide-react';

export default function Navbar({ user: userProp }) {
    const {
    auth,
    notificationMeta = {},
} = usePage().props;

    const user =
        userProp ??
        auth?.user ??
        null;

    const role =
        user?.role ??
        user?.roles?.[0]?.name ??
        user?.roles?.[0] ??
        null;
        const unreadNotifications =
    Number(
        notificationMeta?.unread_count ?? 0
    );

    const linkClass =
        'flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-950';

    return (
        <nav
            dir="rtl"
            className="border-b border-slate-200 bg-white"
        >
            <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">

                <div className="flex flex-wrap items-center gap-1">

                    {/* العقارات العامة */}
                    <Link
                        href="/react-properties"
                        className={linkClass}
                    >
                        <Building2 size={18} />

                        <span>العقارات</span>
                    </Link>
                    {role === 'user' && (
    <Link
        href="/user/react-favorites"
        className={linkClass}
    >
        <Heart size={18} />
        <span>المفضلة</span>
    </Link>
)}

                    {/* عقارات الأدمن */}
                    {role === 'admin' && (
                        <Link
                            href="/admin/react-properties"
                            className={linkClass}
                        >
                            <Building2 size={18} />

                            <span>إدارة العقارات</span>
                        </Link>
                    )}

                    {/* عقارات المالك */}
                    {role === 'owner' && (
                        <Link
                            href="/owner/react-properties"
                            className={linkClass}
                        >
                            <Building2 size={18} />

                            <span>عقاراتي</span>
                        </Link>
                    )}

                    {/* طلبات اهتمام المستخدم */}
                    {role === 'user' && (
                        <Link
                            href="/user/react-inquiries"
                            className={linkClass}
                        >
                            <MessageSquareText size={18} />

                            <span>طلباتي</span>
                        </Link>
                    )}
                    

                    {/* طلبات المهتمين تظهر للمالك فقط */}
                    {role === 'owner' && (
                        <Link
                            href="/react-inquiries"
                            className={linkClass}
                        >
                            <MessageSquareText size={18} />

                            <span>طلبات المهتمين</span>
                        </Link>
                        
                    )}

                    {/* عقود المستخدم */}
                    {role === 'user' && (
                        <Link
                            href="/user/react-contracts"
                            className={linkClass}
                        >
                            <FileText size={18} />

                            <span>عقودي</span>
                        </Link>
                    )}

                    {/* عقود المالك */}
                    {role === 'owner' && (
                        <Link
                            href="/owner/react-contracts"
                            className={linkClass}
                        >
                            <FileText size={18} />

                            <span>عقودي</span>
                        </Link>
                    )}

                    {/* عقود الأدمن */}
                    {role === 'admin' && (
                        <Link
                            href="/admin/react-contracts"
                            className={linkClass}
                        >
                            <FileText size={18} />

                            <span>العقود</span>
                        </Link>
                    )}

                    {/* صيانة المستخدم */}
                    {role === 'user' && (
                        <Link
                            href="/user/react-maintenance"
                            className={linkClass}
                        >
                            <Wrench size={18} />

                            <span>طلبات الصيانة</span>
                        </Link>
                    )}
                    

                    {/* صيانة المالك */}
                    {role === 'owner' && (
                        <Link
                            href="/owner/react-maintenance"
                            className={linkClass}
                        >
                            <Wrench size={18} />

                            <span>طلبات الصيانة</span>
                        </Link>
                    )}

                    {/* فواتير المستخدم */}
                    {role === 'user' && (
                        <Link
                            href="/user/react-invoices"
                            className={linkClass}
                        >
                            <Receipt size={18} />

                            <span>فواتيري</span>
                        </Link>
                    )}

                    {/* فواتير المالك */}
                    {role === 'owner' && (
                        <Link
                            href="/owner/react-invoices"
                            className={linkClass}
                        >
                            <Receipt size={18} />

                            <span>الفواتير</span>
                        </Link>
                    )}

                    {/* فواتير الأدمن */}
                    {role === 'admin' && (
                        <Link
                            href="/admin/react-invoices"
                            className={linkClass}
                        >
                            <Receipt size={18} />

                            <span>الفواتير</span>
                        </Link>
                    )}
                    {role === 'admin' && (
    <a
        href="/properties/report"
        className={linkClass}
    >
        <BarChart3 size={18} />
        التقارير
    </a>
)}

                    {/* لوحة تحكم الأدمن */}
                    {role === 'admin' && (
                        <Link
                            href="/admin/react-dashboard"
                            className={linkClass}
                        >
                            <LayoutDashboard size={18} />

                            <span>لوحة التحكم</span>
                        </Link>
                    )}

                    {/* لوحة تحكم المالك */}
                    {role === 'owner' && (
                        <Link
                            href="/owner/react-dashboard"
                            className={linkClass}
                        >
                            <LayoutDashboard size={18} />

                            <span>لوحة التحكم</span>
                        </Link>
                    )}

                    {/* لوحة تحكم المستخدم */}
                    {role === 'user' && (
                        <Link
                            href="/user/react-dashboard"
                            className={linkClass}
                        >
                            <LayoutDashboard size={18} />

                            <span>لوحة التحكم</span>
                        </Link>
                    )}
                </div>

                <div className="flex items-center gap-3">
                    {user ? (
                        <>
                        <Link
    href="/notifications"
    title="الإشعارات"
    className="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-700"
>
    <Bell size={20} />

    {unreadNotifications > 0 && (
        <span className="absolute -left-2 -top-2 flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
            {unreadNotifications > 99
                ? '99+'
                : unreadNotifications}
        </span>
    )}
</Link>
                            <div className="hidden text-left sm:block">
                                <p className="text-sm font-semibold text-slate-900">
                                    {user.name}
                                </p>

                                <p className="text-xs text-slate-500">
                                    {role === 'owner'
                                        ? 'صاحب عقار'
                                        : role === 'admin'
                                            ? 'مدير'
                                            : 'مستخدم'}
                                </p>
                            </div>

                            <div className="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 font-bold text-white">
                                {user.name
                                    ?.charAt(0)
                                    ?.toUpperCase()}
                            </div>

                            <form
                                method="POST"
                                action="/logout"
                            >
                                <input
                                    type="hidden"
                                    name="_token"
                                    value={
                                        document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            ?.getAttribute(
                                                'content'
                                            ) ?? ''
                                    }
                                />

                                <button
                                    type="submit"
                                    className="flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                                >
                                    <LogOut size={17} />

                                    <span className="hidden sm:inline">
                                        تسجيل الخروج
                                    </span>
                                </button>
                            </form>
                        </>
                    ) : (
                        <>
                            <a
                                href="/login"
                                className="flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                <LogIn size={17} />

                                <span>تسجيل الدخول</span>
                            </a>

                            <a
                                href="/register"
                                className="flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
                            >
                                <UserPlus size={17} />

                                <span>إنشاء حساب</span>
                            </a>
                        </>
                    )}
                </div>
            </div>
        </nav>
    );
}