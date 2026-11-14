import { useEffect, useMemo } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import {
    ArrowRight,
    Building2,
    CalendarDays,
    FileText,
    Save,
    UserRound,
    WalletCards,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

function resolveContractType(purpose) {
    if (['sale', 'بيع', 'للبيع'].includes(purpose)) {
        return 'sale';
    }

    if (['rent', 'إيجار', 'للإيجار'].includes(purpose)) {
        return 'rent';
    }

    return '';
}

function propertyLabel(property) {
    const parts = [
        `#${property.id}`,
        property.type,
        property.city,
        property.purpose === 'sale'
            ? 'للبيع'
            : property.purpose === 'rent'
                ? 'للإيجار'
                : property.purpose,
    ].filter(Boolean);

    return parts.join(' - ');
}

export default function Create({
    properties = [],
    users = [],
    inquiry = null,
    auth = {},
}) {
    const initialPropertyId =
        inquiry?.property_id ??
        inquiry?.property?.id ??
        '';

    const initialUserId =
        inquiry?.sender_id ??
        inquiry?.sender?.id ??
        '';

    const initialType = resolveContractType(
        inquiry?.property?.purpose
    );

    const {
        data,
        setData,
        post,
        processing,
        errors,
    } = useForm({
        property_id: initialPropertyId,
        user_id: initialUserId,
        inquiry_id: inquiry?.id ?? '',
        type: initialType,
        start_date: '',
        end_date: '',
        rental_details: '',
        financial_terms: '',
    });

    const selectedProperty = useMemo(
        () =>
            properties.find(
                (property) =>
                    Number(property.id) ===
                    Number(data.property_id)
            ) ??
            inquiry?.property ??
            null,
        [properties, data.property_id, inquiry]
    );

    useEffect(() => {
        if (!selectedProperty) {
            return;
        }

        const contractType = resolveContractType(
            selectedProperty.purpose
        );

        if (contractType && contractType !== data.type) {
            setData('type', contractType);
        }
    }, [selectedProperty]);

    const isSale = data.type === 'sale';
    const isRent = data.type === 'rent';

    function submit(event) {
        event.preventDefault();

        post('/admin/react-contracts', {
            preserveScroll: true,
        });
    }

    return (
        <>
            <Head title="إضافة عقد جديد" />

            <Navbar user={auth?.user} />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-6xl space-y-7 px-4 sm:px-6 lg:px-8">
                    <div>
                        <Link
                            href="/admin/react-contracts"
                            className="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 transition hover:text-indigo-800"
                        >
                            <ArrowRight className="h-4 w-4" />
                            العودة إلى العقود
                        </Link>
                    </div>

                    <header className="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                        <div className="flex items-start gap-4">
                            <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                                <FileText className="h-7 w-7" />
                            </div>

                            <div>
                                <p className="text-sm font-bold text-indigo-600">
                                    إدارة العقود
                                </p>

                                <h1 className="mt-1 text-3xl font-black text-slate-900">
                                    إضافة عقد جديد
                                </h1>

                                <p className="mt-2 text-slate-500">
                                    أدخل بيانات العقار والعميل وتفاصيل
                                    العقد.
                                </p>
                            </div>
                        </div>

                        {inquiry?.id && (
                            <div className="mt-6 rounded-2xl border border-violet-200 bg-violet-50 p-4 text-violet-800">
                                يتم إنشاء العقد من طلب الاهتمام رقم{' '}
                                <span className="font-black">
                                    #{inquiry.id}
                                </span>
                            </div>
                        )}
                    </header>

                    <form
                        onSubmit={submit}
                        className="space-y-7"
                    >
                        <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-6 flex items-center gap-3 border-b border-slate-100 pb-5">
                                <Building2 className="h-6 w-6 text-indigo-600" />

                                <div>
                                    <h2 className="text-xl font-black text-slate-900">
                                        البيانات الأساسية
                                    </h2>

                                    <p className="mt-1 text-sm text-slate-500">
                                        اختر العقار والعميل ونوع العقد.
                                    </p>
                                </div>
                            </div>

                            <div className="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label
                                        htmlFor="property_id"
                                        className="mb-2 block text-sm font-bold text-slate-700"
                                    >
                                        العقار
                                    </label>

                                    <select
                                        id="property_id"
                                        value={data.property_id}
                                        onChange={(event) =>
                                            setData(
                                                'property_id',
                                                event.target.value
                                            )
                                        }
                                        className="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    >
                                        <option value="">
                                            اختر العقار
                                        </option>

                                        {properties.map((property) => (
                                            <option
                                                key={property.id}
                                                value={property.id}
                                            >
                                                {propertyLabel(property)}
                                            </option>
                                        ))}
                                    </select>

                                    {errors.property_id && (
                                        <p className="mt-2 text-sm font-bold text-red-600">
                                            {errors.property_id}
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label
                                        htmlFor="user_id"
                                        className="mb-2 block text-sm font-bold text-slate-700"
                                    >
                                        العميل / المستأجر
                                    </label>

                                    <select
                                        id="user_id"
                                        value={data.user_id}
                                        onChange={(event) =>
                                            setData(
                                                'user_id',
                                                event.target.value
                                            )
                                        }
                                        className="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    >
                                        <option value="">
                                            اختر العميل
                                        </option>

                                        {users.map((user) => (
                                            <option
                                                key={user.id}
                                                value={user.id}
                                            >
                                                {user.name}
                                                {user.email
                                                    ? ` - ${user.email}`
                                                    : ''}
                                            </option>
                                        ))}
                                    </select>

                                    {errors.user_id && (
                                        <p className="mt-2 text-sm font-bold text-red-600">
                                            {errors.user_id}
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label
                                        htmlFor="type"
                                        className="mb-2 block text-sm font-bold text-slate-700"
                                    >
                                        نوع العقد
                                    </label>

                                    <select
                                        id="type"
                                        value={data.type}
                                        onChange={(event) =>
                                            setData(
                                                'type',
                                                event.target.value
                                            )
                                        }
                                        className="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    >
                                        <option value="">
                                            اختر نوع العقد
                                        </option>

                                        <option value="sale">
                                            عقد بيع
                                        </option>

                                        <option value="rent">
                                            عقد إيجار
                                        </option>
                                    </select>

                                    {errors.type && (
                                        <p className="mt-2 text-sm font-bold text-red-600">
                                            {errors.type}
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label
                                        htmlFor="start_date"
                                        className="mb-2 block text-sm font-bold text-slate-700"
                                    >
                                        تاريخ بدء العقد
                                    </label>

                                    <input
                                        id="start_date"
                                        type="date"
                                        value={data.start_date}
                                        onChange={(event) =>
                                            setData(
                                                'start_date',
                                                event.target.value
                                            )
                                        }
                                        className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    />

                                    {errors.start_date && (
                                        <p className="mt-2 text-sm font-bold text-red-600">
                                            {errors.start_date}
                                        </p>
                                    )}
                                </div>

                                {isRent && (
                                    <div>
                                        <label
                                            htmlFor="end_date"
                                            className="mb-2 block text-sm font-bold text-slate-700"
                                        >
                                            تاريخ نهاية العقد
                                        </label>

                                        <input
                                            id="end_date"
                                            type="date"
                                            value={data.end_date}
                                            onChange={(event) =>
                                                setData(
                                                    'end_date',
                                                    event.target.value
                                                )
                                            }
                                            className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                        />

                                        {errors.end_date && (
                                            <p className="mt-2 text-sm font-bold text-red-600">
                                                {errors.end_date}
                                            </p>
                                        )}
                                    </div>
                                )}
                            </div>
                        </section>

                        {selectedProperty && (
                            <section className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <Building2 className="h-5 w-5 text-indigo-600" />

                                    <p className="mt-3 text-sm font-semibold text-slate-500">
                                        العقار
                                    </p>

                                    <p className="mt-1 font-black text-slate-900">
                                        {selectedProperty.type ??
                                            'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <FileText className="h-5 w-5 text-indigo-600" />

                                    <p className="mt-3 text-sm font-semibold text-slate-500">
                                        الغرض
                                    </p>

                                    <p className="mt-1 font-black text-slate-900">
                                        {isSale
                                            ? 'بيع'
                                            : isRent
                                                ? 'إيجار'
                                                : 'غير محدد'}
                                    </p>
                                </div>

                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <WalletCards className="h-5 w-5 text-indigo-600" />

                                    <p className="mt-3 text-sm font-semibold text-slate-500">
                                        السعر
                                    </p>

                                    <p className="mt-1 font-black text-slate-900">
                                        {Number(
                                            selectedProperty.price ?? 0
                                        ).toLocaleString()}{' '}
                                        {selectedProperty.currency ?? ''}
                                    </p>
                                </div>

                                <div className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                    <CalendarDays className="h-5 w-5 text-indigo-600" />

                                    <p className="mt-3 text-sm font-semibold text-slate-500">
                                        الحالة
                                    </p>

                                    <p className="mt-1 font-black text-slate-900">
                                        {selectedProperty.status ??
                                            'غير محدد'}
                                    </p>
                                </div>
                            </section>
                        )}

                        <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div className="mb-6 flex items-center gap-3 border-b border-slate-100 pb-5">
                                <UserRound className="h-6 w-6 text-emerald-600" />

                                <div>
                                    <h2 className="text-xl font-black text-slate-900">
                                        تفاصيل العقد
                                    </h2>

                                    <p className="mt-1 text-sm text-slate-500">
                                        أدخل شروط وتفاصيل الاتفاق.
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-5">
                                <div>
                                    <label
                                        htmlFor="sale_details"
                                        className="mb-2 block text-sm font-bold text-slate-700"
                                    >
                                        {isRent
                                            ? 'تفاصيل الإيجار'
                                            : 'تفاصيل البيع'}
                                    </label>

                                    <textarea
                                        id="rental_details"
                                        value={data.rental_details}
                                        onChange={(event) =>
                                            setData(
                                                'rental_details',
                                                event.target.value
                                            )
                                        }
                                        rows={5}
                                        placeholder={
                                            isRent
                                                ? 'أدخل مدة الإيجار وشروط استخدام العقار...'
                                                : 'أدخل تفاصيل وشروط بيع العقار...'
                                        }
                                        className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    />

                                    {errors.rental_details && (
                                        <p className="mt-2 text-sm font-bold text-red-600">
                                            {errors.rental_details}
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label
                                        htmlFor="financial_terms"
                                        className="mb-2 block text-sm font-bold text-slate-700"
                                    >
                                        الشروط المالية
                                    </label>

                                    <textarea
                                        id="financial_terms"
                                        value={data.financial_terms}
                                        onChange={(event) =>
                                            setData(
                                                'financial_terms',
                                                event.target.value
                                            )
                                        }
                                        rows={5}
                                        placeholder="أدخل المبلغ وطريقة الدفع والدفعات والمواعيد..."
                                        className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                    />

                                    {errors.financial_terms && (
                                        <p className="mt-2 text-sm font-bold text-red-600">
                                            {errors.financial_terms}
                                        </p>
                                    )}
                                </div>
                            </div>
                        </section>

                        <input
                            type="hidden"
                            value={data.inquiry_id}
                            readOnly
                        />

                        <div className="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <Link
                                href="/admin/react-contracts"
                                className="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 transition hover:bg-slate-100"
                            >
                                إلغاء
                            </Link>

                            <button
                                type="submit"
                                disabled={processing}
                                className="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-7 py-3 font-bold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <Save className="h-5 w-5" />

                                {processing
                                    ? 'جاري حفظ العقد...'
                                    : 'حفظ العقد'}
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </>
    );
}