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
    FilePlus2,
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

function getContractLabel(contract) {
    const property = contract?.property ?? {};
    const customer = contract?.user ?? {};

    return [
        `العقد #${contract.id}`,
        property.type,
        property.city,
        customer.name,
    ]
        .filter(Boolean)
        .join(' — ');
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

export default function Create({
    contracts = [],
    selectedContractId = null,
}) {
    const {
        data,
        setData,
        post,
        processing,
        errors,
    } = useForm({
        contract_id: selectedContractId
            ? String(selectedContractId)
            : '',

        amount: '',
        payment_date: '',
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

        post('/admin/invoices', {
            preserveScroll: true,
        });
    };

    return (
        <>
            <Head title="إنشاء فاتورة جديدة" />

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
                                إنشاء فاتورة جديدة
                            </h1>

                            <p className="mt-2 text-slate-500">
                                اختر عقدًا نشطًا وحدد مبلغ
                                الفاتورة وتاريخ الدفع.
                            </p>
                        </div>

                        <Link
                            href="/admin/react-invoices"
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى الفواتير
                        </Link>
                    </div>

                    <form
                        onSubmit={submit}
                        className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                    >
                        <div className="mb-6 flex items-center gap-3 border-b border-slate-200 pb-5">
                            <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                                <FilePlus2 className="h-6 w-6" />
                            </div>

                            <div>
                                <h2 className="text-xl font-bold text-slate-900">
                                    بيانات الفاتورة
                                </h2>

                                <p className="text-sm text-slate-500">
                                    عدم إدخال تاريخ الدفع يعني
                                    أن الفاتورة غير مدفوعة.
                                </p>
                            </div>
                        </div>

                        {contracts.length === 0 ? (
                            <div className="rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-700">
                                لا توجد عقود نشطة يمكن إنشاء
                                فاتورة لها.
                            </div>
                        ) : (
                            <>
                                <div className="space-y-5">
                                    <label className="block">
                                        <span className="flex items-center gap-2 font-medium text-slate-700">
                                            <Building2 className="h-5 w-5 text-slate-400" />

                                            العقد
                                        </span>

                                        <select
                                            value={
                                                data.contract_id
                                            }
                                            onChange={(
                                                event
                                            ) =>
                                                setData(
                                                    'contract_id',
                                                    event.target
                                                        .value
                                                )
                                            }
                                            className={
                                                inputClass
                                            }
                                        >
                                            <option value="">
                                                اختر العقد
                                            </option>

                                            {contracts.map(
                                                (
                                                    contract
                                                ) => (
                                                    <option
                                                        key={
                                                            contract.id
                                                        }
                                                        value={
                                                            contract.id
                                                        }
                                                    >
                                                        {getContractLabel(
                                                            contract
                                                        )}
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
                                                value={
                                                    data.amount
                                                }
                                                onChange={(
                                                    event
                                                ) =>
                                                    setData(
                                                        'amount',
                                                        event
                                                            .target
                                                            .value
                                                    )
                                                }
                                                placeholder="مثال: 500000"
                                                className={
                                                    inputClass
                                                }
                                            />

                                            <FieldError
                                                message={
                                                    errors.amount
                                                }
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
                                                onChange={(
                                                    event
                                                ) =>
                                                    setData(
                                                        'payment_date',
                                                        event
                                                            .target
                                                            .value
                                                    )
                                                }
                                                className={
                                                    inputClass
                                                }
                                            />

                                            <p className="mt-1 text-xs text-slate-500">
                                                اتركه فارغًا
                                                لحفظ الفاتورة
                                                كغير مدفوعة.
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
                                            معلومات العقد
                                            المحدد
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
                                                        .filter(
                                                            Boolean
                                                        )
                                                        .join(
                                                            ' - '
                                                        ) ||
                                                        'العنوان غير محدد'}
                                                </p>

                                                <p className="mt-2 text-sm text-slate-500">
                                                    العملية:{' '}
                                                    {property.purpose ===
                                                    'rent'
                                                        ? 'إيجار'
                                                        : property.purpose ===
                                                            'sale'
                                                          ? 'بيع'
                                                          : 'غير محدد'}
                                                </p>

                                                <p className="mt-1 text-sm text-slate-500">
                                                    الحالة:{' '}
                                                    {property.status ??
                                                        'غير محدد'}
                                                </p>
                                            </div>

                                            <div className="rounded-xl bg-white p-4 shadow-sm">
                                                <div className="flex items-center gap-2 text-sm font-medium text-slate-500">
                                                    <UserRound className="h-5 w-5" />

                                                    العميل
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
                                                    {
                                                        selectedContract.id
                                                    }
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
                            </>
                        )}

                        <div className="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                            <Link
                                href="/admin/react-invoices"
                                className="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                إلغاء
                            </Link>

                            <button
                                type="submit"
                                disabled={
                                    processing ||
                                    contracts.length === 0
                                }
                                className="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <Save className="h-5 w-5" />

                                {processing
                                    ? 'جاري إنشاء الفاتورة...'
                                    : 'إنشاء الفاتورة'}
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </>
    );
}