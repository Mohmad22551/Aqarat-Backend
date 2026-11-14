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

function formatInputDate(value) {
    if (!value) {
        return '';
    }

    return String(value).slice(0, 10);
}

function formatDate(value) {
    if (!value) {
        return 'غير محدد';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    return new Intl.DateTimeFormat('ar-SY', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(date);
}

const invoiceStatusLabels = {
    unpaid: 'غير مدفوعة',
    paid: 'مدفوعة',
    
};

export default function Edit({
    invoice,
    contracts = [],
}) {
    const {
        data,
        setData,
        put,
        processing,
        errors,
    } = useForm({
        contract_id: String(
            invoice?.contract_id ?? ''
        ),

        amount: invoice?.amount ?? '',

        payment_date: formatInputDate(
            invoice?.payment_date
        ),
    });

    const selectedContract = contracts.find(
        (contract) =>
            String(contract.id) ===
            String(data.contract_id)
    );

    const property =
        selectedContract?.property ?? {};

    const customer =
        selectedContract?.user ?? {};

    const inputClass =
        'mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100';

    const submit = (event) => {
        event.preventDefault();

        put(
            `/admin/invoices/${invoice.id}`,
            {
                preserveScroll: true,
            }
        );
    };

    return (
        <>
            <Head
                title={`تعديل الفاتورة #${invoice.id}`}
            />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p className="text-sm font-semibold text-indigo-600">
                                إدارة الفواتير
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                تعديل الفاتورة #{invoice.id}
                            </h1>

                            <p className="mt-2 text-slate-500">
                                تعديل العقد والمبلغ وتاريخ الدفع.
                            </p>
                        </div>

                        <Link
                            href={`/admin/react-invoices/${invoice.id}`}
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
                                    بيانات الفاتورة
                                </h2>

                                <p className="text-sm text-slate-500">
                                    الحالة الحالية:{' '}
                                    <span className="font-semibold text-slate-700">
                                        {invoiceStatusLabels[
                                            invoice.status
                                        ] ??
                                            invoice.status ??
                                            'غير محددة'}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div className="space-y-5">
                            <label className="block">
                                <span className="flex items-center gap-2 font-medium text-slate-700">
                                    <Building2 className="h-5 w-5 text-slate-400" />

                                    العقد
                                </span>

                                <select
                                    value={data.contract_id}
                                    onChange={(event) =>
                                        setData(
                                            'contract_id',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                >
                                    <option value="">
                                        اختر العقد
                                    </option>

                                    {contracts.map(
                                        (contract) => (
                                            <option
                                                key={contract.id}
                                                value={contract.id}
                                            >
                                                العقد #{contract.id}
                                                {' — '}
                                                {contract.property
                                                    ?.type ??
                                                    'عقار'}
                                                {' — '}
                                                {contract.property
                                                    ?.city ??
                                                    ''}
                                                {' — '}
                                                {contract.user
                                                    ?.name ??
                                                    'مستخدم'}
                                            </option>
                                        )
                                    )}
                                </select>

                                <FieldError
                                    message={
                                        errors.contract_id
                                    }
                                />
                            </label>

                            <div className="grid gap-5 md:grid-cols-2">
                                <label>
                                    <span className="flex items-center gap-2 font-medium text-slate-700">
                                        <CircleDollarSign className="h-5 w-5 text-slate-400" />

                                        مبلغ الفاتورة
                                    </span>

                                    <input
                                        type="number"
                                        min="0.01"
                                        step="0.01"
                                        value={data.amount}
                                        onChange={(event) =>
                                            setData(
                                                'amount',
                                                event.target.value
                                            )
                                        }
                                        className={inputClass}
                                    />

                                    <FieldError
                                        message={errors.amount}
                                    />
                                </label>

                                <label>
                                    <span className="flex items-center gap-2 font-medium text-slate-700">
                                        <CalendarDays className="h-5 w-5 text-slate-400" />

                                        تاريخ الدفع
                                    </span>

                                    <input
                                        type="date"
                                        value={
                                            data.payment_date
                                        }
                                        onChange={(event) =>
                                            setData(
                                                'payment_date',
                                                event.target.value
                                            )
                                        }
                                        className={inputClass}
                                    />

                                    <p className="mt-1 text-xs text-slate-500">
                                        إدخال تاريخ دفع يجعل
                                        الفاتورة مدفوعة، وحذفه
                                        يجعلها غير مدفوعة.
                                    </p>

                                    <FieldError
                                        message={
                                            errors.payment_date
                                        }
                                    />
                                </label>
                            </div>
                        </div>

                        {selectedContract && (
                            <section className="mt-7 rounded-2xl border border-indigo-200 bg-indigo-50 p-5">
                                <h3 className="font-bold text-indigo-900">
                                    معلومات العقد المحدد
                                </h3>

                                <div className="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div className="rounded-xl bg-white p-4 shadow-sm">
                                        <div className="flex items-center gap-2 text-sm font-medium text-slate-500">
                                            <Building2 className="h-5 w-5" />

                                            العقار
                                        </div>

                                        <p className="mt-3 font-bold text-slate-900">
                                            {property.type ??
                                                'غير محدد'}
                                        </p>

                                        <p className="mt-1 text-sm text-slate-500">
                                            {[
                                                property.city,
                                                property.address,
                                            ]
                                                .filter(Boolean)
                                                .join(' - ') ||
                                                'العنوان غير محدد'}
                                        </p>

                                        <p className="mt-2 text-sm text-slate-500">
                                            نوع العملية:{' '}
                                            {property.purpose ===
                                            'rent'
                                                ? 'إيجار'
                                                : property.purpose ===
                                                    'sale'
                                                  ? 'بيع'
                                                  : 'غير محدد'}
                                        </p>

                                        <p className="mt-1 text-sm text-slate-500">
                                            حالة العقار:{' '}
                                            {property.status ??
                                                'غير محددة'}
                                        </p>
                                    </div>

                                    <div className="rounded-xl bg-white p-4 shadow-sm">
                                        <div className="flex items-center gap-2 text-sm font-medium text-slate-500">
                                            <UserRound className="h-5 w-5" />

                                            العميل والعقد
                                        </div>

                                        <p className="mt-3 font-bold text-slate-900">
                                            {customer.name ??
                                                'غير محدد'}
                                        </p>

                                        <p className="mt-1 break-all text-sm text-slate-500">
                                            {customer.email ??
                                                'البريد غير محدد'}
                                        </p>

                                        <p className="mt-2 text-sm text-slate-500">
                                            رقم العقد: #
                                            {selectedContract.id}
                                        </p>

                                        <p className="mt-1 text-sm text-slate-500">
                                            بداية العقد:{' '}
                                            {formatDate(
                                                selectedContract.start_date
                                            )}
                                        </p>

                                        <p className="mt-1 text-sm text-slate-500">
                                            نهاية العقد:{' '}
                                            {formatDate(
                                                selectedContract.end_date
                                            )}
                                        </p>
                                    </div>
                                </div>
                            </section>
                        )}

                        {contracts.length === 0 && (
                            <div className="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-700">
                                لا توجد عقود متاحة لتعديل
                                ارتباط الفاتورة.
                            </div>
                        )}

                        <div className="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                            <Link
                                href={`/admin/react-invoices/${invoice.id}`}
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