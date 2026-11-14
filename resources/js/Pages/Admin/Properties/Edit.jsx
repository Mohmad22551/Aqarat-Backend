import {
    Head,
    Link,
    router,
    useForm,
} from '@inertiajs/react';

import {
    ArrowRight,
    Building2,
    ImagePlus,
    Save,
    Trash2,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

function FieldError({ message }) {
    if (!message) {
        return null;
    }

    return (
        <p className="mt-1 text-sm text-red-600">
            {message}
        </p>
    );
}

function FormField({
    label,
    error,
    children,
    className = '',
}) {
    return (
        <label className={className}>
            <span className="font-medium text-slate-700">
                {label}
            </span>

            {children}

            <FieldError message={error} />
        </label>
    );
}

export default function Edit({ property }) {
    const {
        data,
        setData,
        post,
        processing,
        errors,
        progress,
    } = useForm({
        _method: 'PATCH',
        images: [],
        type: property?.type ?? '',
        purpose: property?.purpose ?? 'sale',
        city: property?.city ?? '',
        address: property?.address ?? '',
        price: property?.price ?? '',
        currency: property?.currency ?? 'SYP',
        area: property?.area ?? '',
        rooms: property?.rooms ?? 0,
        bathrooms: property?.bathrooms ?? 0,
        floors: property?.floors ?? 0,
        status: property?.status ?? 'متاح',

        approval_status:
            property?.approval_status ?? 'pending',

        description: property?.description ?? '',

    
    });

    const selectedImages = Array.isArray(data.images)
        ? data.images
        : [];

    const existingImages = Array.isArray(property?.images)
        ? property.images
        : [];

    const inputClass =
        'mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100';

    const submit = (event) => {
        event.preventDefault();

        post(
            `/admin/react-properties/${property.id}`,
            {
                forceFormData: true,
                preserveScroll: true,
            }
        );
    };
    const deleteImage = (imageId) => {
    const confirmed = window.confirm(
        'هل أنت متأكد من حذف هذه الصورة؟'
    );

    if (!confirmed) {
        return;
    }

    router.delete(
        `/admin/react-properties/${property.id}/images/${imageId}`,
        {
            preserveScroll: true,
        }
    );
};

    return (
        <>
            <Head
                title={`تعديل العقار #${property.id}`}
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
                                إدارة العقارات
                            </p>

                            <h1 className="mt-1 text-3xl font-bold text-slate-900">
                                تعديل العقار #{property.id}
                            </h1>

                            <p className="mt-2 text-slate-500">
                                تعديل بيانات العقار وإضافة
                                صور جديدة وتغيير حالة الموافقة.
                            </p>
                        </div>

                        <Link
                            href={`/admin/react-properties/${property.id}`}
                            className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <ArrowRight className="h-5 w-5" />

                            العودة إلى التفاصيل
                        </Link>
                    </div>

                    <form
                        onSubmit={submit}
                        encType="multipart/form-data"
                        className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                    >
                        <div className="mb-6 flex items-center gap-3 border-b border-slate-200 pb-5">
                            <div className="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                                <Building2 className="h-6 w-6" />
                            </div>

                            <div>
                                <h2 className="text-xl font-bold text-slate-900">
                                    بيانات العقار
                                </h2>

                                <p className="text-sm text-slate-500">
                                    المالك:{' '}
                                    {property?.user?.name ??
                                        'غير معروف'}
                                </p>

                                {property?.user?.email && (
                                    <p className="text-xs text-slate-400">
                                        {property.user.email}
                                    </p>
                                )}
                            </div>
                        </div>

                        <div className="grid gap-5 md:grid-cols-2">
                            <FormField
                                label="نوع العقار"
                                error={errors.type}
                            >
                                <input
                                    type="text"
                                    value={data.type}
                                    onChange={(event) =>
                                        setData(
                                            'type',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                    placeholder="مثال: شقة، فيلا، أرض"
                                />
                            </FormField>

                            <FormField
                                label="نوع العملية"
                                error={errors.purpose}
                            >
                                <select
                                    value={data.purpose}
                                    onChange={(event) =>
                                        setData(
                                            'purpose',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                >
                                    <option value="sale">
                                        للبيع
                                    </option>

                                    <option value="rent">
                                        للإيجار
                                    </option>
                                </select>
                            </FormField>

                            <FormField
                                label="المدينة"
                                error={errors.city}
                            >
                                <input
                                    type="text"
                                    value={data.city}
                                    onChange={(event) =>
                                        setData(
                                            'city',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="العنوان"
                                error={errors.address}
                            >
                                <input
                                    type="text"
                                    value={data.address}
                                    onChange={(event) =>
                                        setData(
                                            'address',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="السعر"
                                error={errors.price}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    value={data.price}
                                    onChange={(event) =>
                                        setData(
                                            'price',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="العملة"
                                error={errors.currency}
                            >
                                <select
                                    value={data.currency}
                                    onChange={(event) =>
                                        setData(
                                            'currency',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                >
                                    <option value="SYP">
                                        ليرة سورية — SYP
                                    </option>

                                    <option value="USD">
                                        دولار أمريكي — USD
                                    </option>
                                </select>
                            </FormField>

                            <FormField
                                label="المساحة بالمتر المربع"
                                error={errors.area}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    value={data.area}
                                    onChange={(event) =>
                                        setData(
                                            'area',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="عدد الغرف"
                                error={errors.rooms}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    value={data.rooms}
                                    onChange={(event) =>
                                        setData(
                                            'rooms',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="عدد الحمامات"
                                error={errors.bathrooms}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    value={data.bathrooms}
                                    onChange={(event) =>
                                        setData(
                                            'bathrooms',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="عدد الطوابق"
                                error={errors.floors}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    value={data.floors}
                                    onChange={(event) =>
                                        setData(
                                            'floors',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </FormField>

                            <FormField
                                label="حالة العقار"
                                error={errors.status}
                            >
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
                                    <option value="متاح">
                                        متاح
                                    </option>

                                    <option value="مباع">
                                        مباع
                                    </option>

                                    <option value="مؤجر">
                                        مؤجر
                                    </option>
                                </select>
                            </FormField>

                            <FormField
                                label="حالة موافقة الأدمن"
                                error={
                                    errors.approval_status
                                }
                            >
                                <select
                                    value={
                                        data.approval_status
                                    }
                                    onChange={(event) =>
                                        setData(
                                            'approval_status',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                >
                                    <option value="pending">
                                        قيد المراجعة
                                    </option>

                                    <option value="approved">
                                        تمت الموافقة
                                    </option>

                                    <option value="rejected">
                                        مرفوض
                                    </option>
                                </select>
                            </FormField>
                        </div>

                        <FormField
                            label="وصف العقار"
                            error={errors.description}
                            className="mt-5 block"
                        >
                            <textarea
                                rows="6"
                                value={data.description}
                                onChange={(event) =>
                                    setData(
                                        'description',
                                        event.target.value
                                    )
                                }
                                className={inputClass}
                                placeholder="اكتب وصفًا تفصيليًا للعقار..."
                            />
                        </FormField>

                        <section className="mt-8 rounded-2xl border border-dashed border-indigo-300 bg-indigo-50/50 p-6">
                            <div className="flex items-start gap-3">
                                <div className="rounded-xl bg-indigo-600 p-3 text-white">
                                    <ImagePlus className="h-6 w-6" />
                                </div>

                                <div>
                                    <h3 className="font-bold text-slate-900">
                                        صور العقار
                                    </h3>

                                    <p className="mt-1 text-sm text-slate-500">
                                        يمكنك إضافة حتى 10 صور
                                        جديدة بصيغة JPG أو PNG أو
                                        WEBP، وحجم أقصى 5MB للصورة.
                                    </p>
                                </div>
                            </div>

                            {existingImages.length > 0 && (
                                <div className="mt-6">
                                    <p className="text-sm font-semibold text-slate-700">
                                        الصور الحالية (
                                        {existingImages.length})
                                    </p>

                                   <div className="mt-3 grid gap-3 sm:grid-cols-2 md:grid-cols-4">
    {existingImages.map((image, index) => (
        <div
            key={image.id ?? index}
            className="group relative overflow-hidden rounded-xl border border-slate-200 bg-white"
        >
            <img
                src={
                    image.full_url ??
                    `/storage/${image.image_path}`
                }
                alt={`صورة العقار ${index + 1}`}
                className="h-32 w-full object-cover"
            />

            <button
                type="button"
                onClick={() => deleteImage(image.id)}
                className="absolute left-2 top-2 inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-bold text-white shadow transition hover:bg-red-700"
                title="حذف الصورة"
            >
                <Trash2 className="h-4 w-4" />
                حذف
            </button>
        </div>
    ))}
</div>
                                </div>
                            )}

                            <label className="mt-6 block">
                                <span className="text-sm font-semibold text-slate-700">
                                    اختيار صور جديدة
                                </span>

                                <input
                                    type="file"
                                    multiple
                                    accept="image/jpeg,image/png,image/webp"
                                    onChange={(event) => {
                                        const files =
                                            Array.from(
                                                event.target
                                                    .files ?? []
                                            );

                                        setData(
                                            'images',
                                            files
                                        );
                                    }}
                                    className="mt-3 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 file:ml-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-indigo-700"
                                />
                            </label>

                            {selectedImages.length > 0 && (
                                <div className="mt-6">
                                    <div className="flex items-center justify-between gap-3">
                                        <p className="text-sm font-semibold text-emerald-700">
                                            تم اختيار{' '}
                                            {
                                                selectedImages.length
                                            }{' '}
                                            صورة جديدة
                                        </p>

                                        <button
                                            type="button"
                                            onClick={() =>
                                                setData(
                                                    'images',
                                                    []
                                                )
                                            }
                                            className="rounded-lg border border-red-200 bg-white px-3 py-1.5 text-sm font-medium text-red-600 transition hover:bg-red-50"
                                        >
                                            إلغاء الصور المختارة
                                        </button>
                                    </div>

                                    <div className="mt-3 grid gap-3 sm:grid-cols-2 md:grid-cols-4">
                                        {selectedImages.map(
                                            (image, index) => (
                                                <div
                                                    key={`${image.name}-${image.size}-${index}`}
                                                    className="overflow-hidden rounded-xl border border-slate-200 bg-white"
                                                >
                                                    <img
                                                        src={URL.createObjectURL(
                                                            image
                                                        )}
                                                        alt={`صورة مختارة ${index + 1}`}
                                                        className="h-32 w-full object-cover"
                                                    />

                                                    <p className="truncate px-3 pt-2 text-xs font-medium text-slate-600">
                                                        {
                                                            image.name
                                                        }
                                                    </p>

                                                    <p className="px-3 pb-2 text-xs text-slate-400">
                                                        {(
                                                            image.size /
                                                            1024 /
                                                            1024
                                                        ).toFixed(
                                                            2
                                                        )}{' '}
                                                        MB
                                                    </p>
                                                </div>
                                            )
                                        )}
                                    </div>
                                </div>
                            )}

                            <FieldError
                                message={errors.images}
                            />

                            {Object.entries(errors)
                                .filter(([key]) =>
                                    key.startsWith(
                                        'images.'
                                    )
                                )
                                .map(
                                    ([
                                        key,
                                        message,
                                    ]) => (
                                        <p
                                            key={key}
                                            className="mt-1 text-sm text-red-600"
                                        >
                                            {message}
                                        </p>
                                    )
                                )}

                            {progress && (
                                <div className="mt-6">
                                    <div className="flex items-center justify-between text-sm text-slate-600">
                                        <span>
                                            جاري رفع الصور
                                        </span>

                                        <span>
                                            {
                                                progress.percentage
                                            }
                                            %
                                        </span>
                                    </div>

                                    <div className="mt-2 h-2 overflow-hidden rounded-full bg-slate-200">
                                        <div
                                            className="h-full bg-indigo-600 transition-all"
                                            style={{
                                                width: `${progress.percentage}%`,
                                            }}
                                        />
                                    </div>
                                </div>
                            )}
                        </section>

                        <div className="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
                            <Link
                                href={`/admin/react-properties/${property.id}`}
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
                                    ? 'جاري الحفظ والرفع...'
                                    : 'حفظ التعديلات'}
                            </button>
                        </div>
                    </form>
                </div>
            </main>
        </>
    );
}