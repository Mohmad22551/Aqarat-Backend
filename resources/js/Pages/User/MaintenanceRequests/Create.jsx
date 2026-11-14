import { Head, Link, useForm } from '@inertiajs/react';
import {
    ArrowRight,
    Building2,
    MapPin,
    Wrench,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Create({
    properties = [],
}) {
    const {
        data,
        setData,
        post,
        processing,
        errors,
    } = useForm({
        property_id: '',
        problem: '',
        maintenance_location: '',
        priority: 'normal',
    });

    const submit = (event) => {
        event.preventDefault();

        post('/user/react-maintenance');
    };

    return (
        <>
            <Head title="طلب صيانة جديد" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-3xl px-4">
                    <Link
                        href="/user/react-maintenance"
                        className="mb-6 inline-flex items-center gap-2 font-bold text-indigo-600"
                    >
                        <ArrowRight size={18} />
                        العودة إلى طلبات الصيانة
                    </Link>

                    <div className="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                        <div className="mb-7 flex items-center gap-3">
                            <div className="rounded-2xl bg-indigo-100 p-3 text-indigo-600">
                                <Wrench size={26} />
                            </div>

                            <div>
                                <h1 className="text-2xl font-bold">
                                    طلب صيانة جديد
                                </h1>

                                <p className="text-sm text-slate-500">
                                    أدخل تفاصيل المشكلة ومكان الصيانة.
                                </p>
                            </div>
                        </div>

                        {properties.length === 0 ? (
                            <div className="rounded-2xl bg-amber-50 p-5 font-semibold text-amber-800">
                                لا يوجد لديك عقد إيجار نشط
                                يسمح بإرسال طلب صيانة.
                            </div>
                        ) : (
                            <form
                                onSubmit={submit}
                                className="space-y-6"
                            >
                                <div>
                                    <label className="mb-2 block font-bold">
                                        العقار
                                    </label>

                                    <div className="relative">
                                        <Building2 className="absolute right-3 top-3.5 h-5 w-5 text-slate-400" />

                                        <select
                                            value={data.property_id}
                                            onChange={(e) =>
                                                setData(
                                                    'property_id',
                                                    e.target.value
                                                )
                                            }
                                            className="w-full rounded-xl border border-slate-300 py-3 pr-11 pl-4"
                                        >
                                            <option value="">
                                                اختر العقار
                                            </option>

                                            {properties.map(
                                                (property) => (
                                                    <option
                                                        key={property.id}
                                                        value={property.id}
                                                    >
                                                        #{property.id}
                                                        {' - '}
                                                        {property.type}
                                                        {' - '}
                                                        {property.city}
                                                        {' - '}
                                                        {property.address}
                                                    </option>
                                                )
                                            )}
                                        </select>
                                    </div>

                                    {errors.property_id && (
                                        <p className="mt-2 text-sm text-red-600">
                                            {errors.property_id}
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label className="mb-2 block font-bold">
                                        المشكلة
                                    </label>

                                    <textarea
                                        rows="5"
                                        value={data.problem}
                                        onChange={(e) =>
                                            setData(
                                                'problem',
                                                e.target.value
                                            )
                                        }
                                        placeholder="مثال: يوجد تسرب مياه من المغسلة..."
                                        className="w-full rounded-xl border border-slate-300 p-4"
                                    />

                                    {errors.problem && (
                                        <p className="mt-2 text-sm text-red-600">
                                            {errors.problem}
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label className="mb-2 block font-bold">
                                        مكان الصيانة
                                    </label>

                                    <div className="relative">
                                        <MapPin className="absolute right-3 top-3.5 h-5 w-5 text-slate-400" />

                                        <input
                                            type="text"
                                            value={
                                                data.maintenance_location
                                            }
                                            onChange={(e) =>
                                                setData(
                                                    'maintenance_location',
                                                    e.target.value
                                                )
                                            }
                                            placeholder="مثال: الحمام الرئيسي"
                                            className="w-full rounded-xl border border-slate-300 py-3 pr-11 pl-4"
                                        />
                                    </div>

                                    {errors.maintenance_location && (
                                        <p className="mt-2 text-sm text-red-600">
                                            {
                                                errors.maintenance_location
                                            }
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label className="mb-2 block font-bold">
                                        الأولوية
                                    </label>

                                    <div className="grid gap-3 sm:grid-cols-2">
                                        <label className="cursor-pointer rounded-xl border border-slate-300 p-4">
                                            <input
                                                type="radio"
                                                name="priority"
                                                value="normal"
                                                checked={
                                                    data.priority ===
                                                    'normal'
                                                }
                                                onChange={(e) =>
                                                    setData(
                                                        'priority',
                                                        e.target.value
                                                    )
                                                }
                                            />

                                            <span className="mr-2 font-bold">
                                                عادي
                                            </span>
                                        </label>

                                        <label className="cursor-pointer rounded-xl border border-red-300 bg-red-50 p-4">
                                            <input
                                                type="radio"
                                                name="priority"
                                                value="urgent"
                                                checked={
                                                    data.priority ===
                                                    'urgent'
                                                }
                                                onChange={(e) =>
                                                    setData(
                                                        'priority',
                                                        e.target.value
                                                    )
                                                }
                                            />

                                            <span className="mr-2 font-bold text-red-700">
                                                عاجل
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="w-full rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white hover:bg-indigo-700 disabled:opacity-50"
                                >
                                    {processing
                                        ? 'جاري الإرسال...'
                                        : 'إرسال طلب الصيانة'}
                                </button>
                            </form>
                        )}
                    </div>
                </div>
            </main>
        </>
    );
}