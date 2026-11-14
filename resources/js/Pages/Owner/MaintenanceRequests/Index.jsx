import { Head, Link } from '@inertiajs/react';
import {
    AlertTriangle,
    Eye,
    MapPin,
    User,
    Wrench,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Index({
    requests,
}) {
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
                    <div className="mb-8">
                        <h1 className="text-3xl font-bold">
                            طلبات الصيانة
                        </h1>

                        <p className="mt-2 text-slate-500">
                            طلبات الصيانة الخاصة بعقاراتك.
                        </p>
                    </div>

                    <div className="space-y-4">
                        {items.length === 0 ? (
                            <div className="rounded-2xl bg-white p-10 text-center">
                                لا توجد طلبات صيانة.
                            </div>
                        ) : (
                            items.map((item) => (
                                <div
                                    key={item.id}
                                    className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                                >
                                    <div className="flex flex-wrap justify-between gap-4">
                                        <div>
                                            <h2 className="flex items-center gap-2 font-bold">
                                                <Wrench
                                                    size={19}
                                                    className="text-indigo-600"
                                                />
                                                طلب #{item.id}
                                            </h2>

                                            <p className="mt-3 font-semibold">
                                                {item.problem}
                                            </p>

                                            <p className="mt-3 flex items-center gap-2 text-sm text-slate-500">
                                                <User size={16} />
                                                {item.user?.name}
                                                {' - '}
                                                {item.user?.email}
                                            </p>

                                            <p className="mt-2 flex items-center gap-2 text-sm text-slate-500">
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
                                                className={`rounded-full px-3 py-1 text-sm font-bold ${
                                                    item.priority ===
                                                    'urgent'
                                                        ? 'bg-red-100 text-red-700'
                                                        : 'bg-slate-100 text-slate-700'
                                                }`}
                                            >
                                                {item.priority ===
                                                'urgent' ? (
                                                    <span className="inline-flex items-center gap-1">
                                                        <AlertTriangle
                                                            size={15}
                                                        />
                                                        عاجل
                                                    </span>
                                                ) : (
                                                    'عادي'
                                                )}
                                            </span>

                                            <Link
                                                href={`/owner/react-maintenance/${item.id}`}
                                                className="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 font-bold text-white"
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