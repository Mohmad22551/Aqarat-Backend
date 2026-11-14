import {
    Head,
    Link,
    useForm,
} from '@inertiajs/react';

import {
    ArrowRight,
    Building2,
    CalendarDays,
    Save,
    User,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Edit({
    auth,
    contract = {},
}) {
    const property = contract.property ?? {};
    const customer = contract.user ?? {};

    const isRent =
        property.purpose === 'rent';

    const {
        data,
        setData,
        patch,
        processing,
        errors,
    } = useForm({
        rental_details:
            contract.rental_details ?? '',

        financial_terms:
            contract.financial_terms ?? '',

        start_date:
            contract.start_date
                ? String(contract.start_date).split('T')[0]
                : '',

        end_date:
            contract.end_date
                ? String(contract.end_date).split('T')[0]
                : '',
    });

    const submit = (event) => {
        event.preventDefault();

        patch(
            `/owner/react-contracts/${contract.id}`
        );
    };

    return (
        <>
            <Head
                title={`تعديل العقد #${contract.id}`}
            />

            <Navbar user={auth?.user} />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h1 className="text-3xl font-bold text-slate-900">
                                تعديل العقد #{contract.id}
                            </h1>

                            <p className="mt-2 text-slate-500">
                                عدّل بيانات المسودة قبل إرسالها للإدارة.
                            </p>
                        </div>

                        <Link
                            href={`/owner/react-contracts/${contract.id}`}
                            className="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700"
                        >
                            <ArrowRight size={18} />
                            العودة للعقد
                        </Link>
                    </div>

                    {contract.status ===
                        'rejected' && (
                        <div className="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">
                            تم رفض العقد من الإدارة. يمكنك تعديله ثم إرساله من جديد.
                        </div>
                    )}

                    <div className="mb-6 grid gap-5 md:grid-cols-2">
                        <div className="rounded-2xl border bg-white p-5 shadow-sm">
                            <div className="mb-4 flex items-center gap-2 font-bold">
                                <Building2 className="text-indigo-600" />
                                العقار
                            </div>

                            <p className="font-bold">
                                {property.type ??
                                    'غير محدد'}
                            </p>

                            <p className="mt-2 text-sm text-slate-500">
                                {[
                                    property.city,
                                    property.address,
                                ]
                                    .filter(Boolean)
                                    .join(' - ')}
                            </p>
                        </div>

                        <div className="rounded-2xl border bg-white p-5 shadow-sm">
                            <div className="mb-4 flex items-center gap-2 font-bold">
                                <User className="text-indigo-600" />
                                العميل
                            </div>

                            <p className="font-bold">
                                {customer.name ??
                                    'غير محدد'}
                            </p>

                            <p className="mt-2 text-sm text-slate-500">
                                {customer.email}
                            </p>
                        </div>
                    </div>

                    <form
                        onSubmit={submit}
                        className="space-y-6"
                    >
                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-5 flex items-center gap-2">
                                <CalendarDays className="text-indigo-600" />
                                <h2 className="font-bold">
                                    مدة العقد
                                </h2>
                            </div>

                            <div className="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label className="mb-2 block text-sm font-bold">
                                        تاريخ البداية
                                    </label>

                                    <input
                                        type="date"
                                        value={data.start_date}
                                        onChange={(e) =>
                                            setData(
                                                'start_date',
                                                e.target.value
                                            )
                                        }
                                        className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                    />

                                    {errors.start_date && (
                                        <p className="mt-2 text-sm text-red-600">
                                            {errors.start_date}
                                        </p>
                                    )}
                                </div>

                                {isRent && (
                                    <div>
                                        <label className="mb-2 block text-sm font-bold">
                                            تاريخ النهاية
                                        </label>

                                        <input
                                            type="date"
                                            value={data.end_date}
                                            onChange={(e) =>
                                                setData(
                                                    'end_date',
                                                    e.target.value
                                                )
                                            }
                                            className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                        />

                                        {errors.end_date && (
                                            <p className="mt-2 text-sm text-red-600">
                                                {errors.end_date}
                                            </p>
                                        )}
                                    </div>
                                )}
                            </div>
                        </section>

                        <section className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-5">
                                <label className="mb-2 block text-sm font-bold">
                                    تفاصيل العقد
                                </label>

                                <textarea
                                    rows={5}
                                    value={
                                        data.rental_details
                                    }
                                    onChange={(e) =>
                                        setData(
                                            'rental_details',
                                            e.target.value
                                        )
                                    }
                                    className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                />
                            </div>

                            <div>
                                <label className="mb-2 block text-sm font-bold">
                                    الشروط المالية
                                </label>

                                <textarea
                                    rows={5}
                                    value={
                                        data.financial_terms
                                    }
                                    onChange={(e) =>
                                        setData(
                                            'financial_terms',
                                            e.target.value
                                        )
                                    }
                                    className="w-full rounded-xl border border-slate-300 px-4 py-3"
                                />
                            </div>
                        </section>

                        <div className="flex justify-end">
                            <button
                                type="submit"
                                disabled={processing}
                                className="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white disabled:opacity-60"
                            >
                                <Save size={18} />

                                {processing
                                    ? 'جاري الحفظ...'
                                    : 'حفظ التعديلات'}
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </>
    );
}