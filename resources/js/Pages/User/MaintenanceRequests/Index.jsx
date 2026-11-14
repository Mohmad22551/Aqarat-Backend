import { Head, Link, usePage } from '@inertiajs/react';
import {
    AlertTriangle,
    Eye,
    MapPin,
    Plus,
    Wrench,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Index({
    requests,
}) {
    const { flash = {} } = usePage().props;

    const items = requests?.data ?? [];

    return (
        <>
            <Head title="طلبات الصيانة" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl px-4">
                    <div className="mb-8 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h1 className="text-3xl font-bold">
                                طلبات الصيانة
                            </h1>

                            <p className="mt-2 text-slate-500">
                                جميع طلبات الصيانة التي أرسلتها.
                            </p>
                        </div>

                        <Link
                            href="/user/react-maintenance/create"
                            className="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white"
                        >
                            <Plus size={18} />
                            طلب صيانة جديد
                        </Link>
                    </div>

                    {flash.success && (
                        <div className="mb-6 rounded-xl bg-emerald-50 p-4 font-semibold text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    <div className="space-y-4">
                        {items.length === 0 ? (
                            <div className="rounded-2xl bg-white p-10 text-center shadow-sm">
                                لا توجد طلبات صيانة حتى الآن.
                            </div>
                        ) : (
                            items.map((item) => (
                                <div
                                    key={item.id}
                                    className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                                >
                                    <div className="flex flex-wrap items-start justify-between gap-4">
                                        <div>
                                            <div className="mb-3 flex items-center gap-2">
                                                <Wrench
                                                    size={20}
                                                    className="text-indigo-600"
                                                />

                                                <h2 className="font-bold">
                                                    طلب صيانة #{item.id}
                                                </h2>
                                            </div>

                                            <p className="font-semibold text-slate-700">
                                                {item.problem}
                                            </p>

                                            <p className="mt-3 flex items-center gap-2 text-sm text-slate-500">
                                                <MapPin size={16} />
                                                {
                                                    item.maintenance_location
                                                }
                                            </p>

                                            <p className="mt-2 text-sm text-slate-500">
                                                العقار:{' '}
                                                {item.property?.type}
                                                {' - '}
                                                {item.property?.city}
                                                {' - '}
                                                {item.property?.address}
                                            </p>
                                        </div>

                                        <div className="flex flex-col items-end gap-3">
                                            <span
                                                className={`inline-flex items-center gap-1 rounded-full px-3 py-1 text-sm font-bold ${
                                                    item.priority ===
                                                    'urgent'
                                                        ? 'bg-red-100 text-red-700'
                                                        : 'bg-slate-100 text-slate-700'
                                                }`}
                                            >
                                                {item.priority ===
                                                'urgent' ? (
                                                    <AlertTriangle
                                                        size={15}
                                                    />
                                                ) : null}

                                                {item.priority ===
                                                'urgent'
                                                    ? 'عاجل'
                                                    : 'عادي'}
                                            </span>

                                            <Link
                                                href={`/user/react-maintenance/${item.id}`}
                                                className="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-4 py-2 font-bold text-slate-700"
                                            >
                                                <Eye size={17} />
                                                التفاصيل
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            ))
                        )}
                    </div>
                </div>
            </main>
        </>
    );
}