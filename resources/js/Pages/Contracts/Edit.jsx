import {
    Head,
    Link,
    useForm,
} from '@inertiajs/react';

import {
    ArrowRight,
    Building2,
    CalendarDays,
    CircleDollarSign,
    FileText,
    Save,
    UserRound,
} from 'lucide-react';

import Navbar from '../../Components/Navbar';

function FieldError({ message }) {
    if (!message) {
        return null;
    }

    return (
        <p className="mt-1 text-sm font-medium text-red-600">
            {message}
        </p>
    );
}

function toDateInput(value) {
    if (!value) {
        return '';
    }

    return String(value).slice(0, 10);
}

export default function Edit({
    contract,
    properties = [],
    users = [],
}) {
    const {
        data,
        setData,
        patch,
        processing,
        errors,
    } = useForm({
        property_id:
            String(contract.property_id ?? ''),

        user_id:
            String(contract.user_id ?? ''),

        start_date:
            toDateInput(contract.start_date),

        end_date:
            toDateInput(contract.end_date),

        status:
            contract.status ?? 'draft',

        rental_details:
            contract.rental_details ?? '',

        financial_terms:
            contract.financial_terms ?? '',
    });

    const selectedProperty = properties.find(
        (property) =>
            String(property.id) ===
            String(data.property_id)
    );

    const isRental =
        selectedProperty?.purpose === 'rent';

    const inputClass =
        'mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100';

    const submit = (event) => {
        event.preventDefault();

        patch(
            `/admin/contracts/${contract.id}`,
            {
                preserveScroll: true,
            }
        );
    };

    return (
        <>
            <Head
                title={`تعديل العقد #${contract.id}`}
            />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                إدارة العقود
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                تعديل العقد #{contract.id}
                            </h1>

                            <p className="mt-2 text-slate-500">
                                تعديل بيانات العقار والعميل
                                والتواريخ وحالة العقد.
                            </p>
                        </div>

                        <Link
                            href={`/admin/react-contracts/${contract.id}`}
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى التفاصيل
                        </Link>
                    </div>

                    <form
                        onSubmit={submit}
                        className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                    >
                        <div className="mb-6 flex items-center gap-3 border-b border-slate-200 pb-5">
                            <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                                <FileText className="h-6 w-6" />
                            </div>

                            <div>
                                <h2 className="text-xl font-bold text-slate-900">
                                    بيانات العقد
                                </h2>

                                <p className="text-sm text-slate-500">
                                    اختر العقار والعميل ثم عدّل
                                    تفاصيل العقد.
                                </p>
                            </div>
                        </div>

                        <div className="grid gap-5 md:grid-cols-2">
                            <label>
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <Building2 className="h-5 w-5 text-slate-400" />

                                    العقار
                                </span>

                                <select
                                    value={data.property_id}
                                    onChange={(event) => {
                                        const propertyId =
                                            event.target.value;

                                        const property =
                                            properties.find(
                                                (item) =>
                                                    String(
                                                        item.id
                                                    ) ===
                                                    String(
                                                        propertyId
                                                    )
                                            );

                                        setData((current) => ({
                                            ...current,

                                            property_id:
                                                propertyId,

                                            end_date:
                                                property?.purpose ===
                                                'sale'
                                                    ? ''
                                                    : current.end_date,
                                        }));
                                    }}
                                    className={inputClass}
                                >
                                    <option value="">
                                        اختر العقار
                                    </option>

                                    {properties.map(
                                        (property) => (
                                            <option
                                                key={
                                                    property.id
                                                }
                                                value={
                                                    property.id
                                                }
                                            >
                                                #
                                                {property.id} —{' '}
                                                {property.type ??
                                                    'عقار'}{' '}
                                                —{' '}
                                                {property.city ??
                                                    ''}{' '}
                                                {property.address ??
                                                    ''}
                                            </option>
                                        )
                                    )}
                                </select>

                                <FieldError
                                    message={
                                        errors.property_id
                                    }
                                />
                            </label>

                            <label>
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <UserRound className="h-5 w-5 text-slate-400" />

                                    العميل
                                </span>

                                <select
                                    value={data.user_id}
                                    onChange={(event) =>
                                        setData(
                                            'user_id',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                >
                                    <option value="">
                                        اختر العميل
                                    </option>

                                    {users.map((user) => (
                                        <option
                                            key={user.id}
                                            value={user.id}
                                        >
                                            {user.name} —{' '}
                                            {user.email}
                                        </option>
                                    ))}
                                </select>

                                <FieldError
                                    message={errors.user_id}
                                />
                            </label>

                            <label>
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <CalendarDays className="h-5 w-5 text-slate-400" />

                                    تاريخ البداية
                                </span>

                                <input
                                    type="date"
                                    value={data.start_date}
                                    onChange={(event) =>
                                        setData(
                                            'start_date',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />

                                <FieldError
                                    message={
                                        errors.start_date
                                    }
                                />
                            </label>

                            <label>
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <CalendarDays className="h-5 w-5 text-slate-400" />

                                    تاريخ الانتهاء
                                </span>

                                <input
                                    type="date"
                                    value={data.end_date}
                                    disabled={!isRental}
                                    onChange={(event) =>
                                        setData(
                                            'end_date',
                                            event.target.value
                                        )
                                    }
                                    className={`${inputClass} disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400`}
                                />

                                <p className="mt-1 text-xs text-slate-500">
                                    {isRental
                                        ? 'تاريخ الانتهاء مطلوب لعقد الإيجار.'
                                        : 'عقد البيع لا يحتاج تاريخ انتهاء.'}
                                </p>

                                <FieldError
                                    message={errors.end_date}
                                />
                            </label>

                            <label className="md:col-span-2">
                                <span className="font-medium text-slate-700">
                                    حالة العقد
                                </span>

                                <select
                                    value={data.status}
                                    onChange={(event) =>
                                        setData(
                                            'status',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                >
                                    <option value="draft">
                                        مسودة
                                    </option>

                                    <option value="active">
                                        نشط
                                    </option>

                                    <option value="completed">
                                        مكتمل
                                    </option>

                                    <option value="expired">
                                        منتهي
                                    </option>

                                    <option value="cancelled">
                                        ملغى
                                    </option>
                                </select>

                                <FieldError
                                    message={errors.status}
                                />
                            </label>
                        </div>

                        {selectedProperty && (
                            <div className="mt-6 rounded-xl border border-indigo-200 bg-indigo-50 p-4">
                                <p className="font-semibold text-indigo-900">
                                    العقار المحدد
                                </p>

                                <div className="mt-2 flex flex-wrap gap-x-6 gap-y-2 text-sm text-indigo-700">
                                    <span>
                                        النوع:{' '}
                                        {selectedProperty.type ??
                                            'غير محدد'}
                                    </span>

                                    <span>
                                        العملية:{' '}
                                        {selectedProperty.purpose ===
                                        'rent'
                                            ? 'إيجار'
                                            : 'بيع'}
                                    </span>

                                    <span>
                                        الحالة:{' '}
                                        {selectedProperty.status ??
                                            'غير محدد'}
                                    </span>
                                </div>
                            </div>
                        )}

                        <div className="mt-6 grid gap-5 lg:grid-cols-2">
                            <label>
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <FileText className="h-5 w-5 text-slate-400" />

                                    تفاصيل العقد
                                </span>

                                <textarea
                                    rows="8"
                                    value={
                                        data.rental_details
                                    }
                                    onChange={(event) =>
                                        setData(
                                            'rental_details',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                    placeholder="اكتب تفاصيل العقد، شروط التسليم، مدة الإشعار..."
                                />

                                <FieldError
                                    message={
                                        errors.rental_details
                                    }
                                />
                            </label>

                            <label>
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <CircleDollarSign className="h-5 w-5 text-slate-400" />

                                    الشروط المالية
                                </span>

                                <textarea
                                    rows="8"
                                    value={
                                        data.financial_terms
                                    }
                                    onChange={(event) =>
                                        setData(
                                            'financial_terms',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                    placeholder="اكتب قيمة الدفعات، التأمين، طريقة الدفع..."
                                />

                                <FieldError
                                    message={
                                        errors.financial_terms
                                    }
                                />
                            </label>
                        </div>

                        <div className="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                            <Link
                                href={`/admin/react-contracts/${contract.id}`}
                                className="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                إلغاء
                            </Link>

                            <button
                                type="submit"
                                disabled={processing}
                                className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <Save className="h-5 w-5" />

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