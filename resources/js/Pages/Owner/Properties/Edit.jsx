import { Head, Link, useForm,  router, } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import {
    ArrowRight,
    Building2,
    ImagePlus,
    Save,
    X,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';

export default function Edit({
    property,
    auth = {},
}) {
    const {
        data,
        setData,
        post,
        processing,
        errors,
    } = useForm({
        _method: 'PATCH',
        type: property.type ?? '',
        purpose: property.purpose ?? 'sale',
        rent_period:
            property.rent_period ??
            (property.purpose === 'rent'
                ? 'monthly'
                : ''),
        city: property.city ?? '',
        address: property.address ?? '',
        price: property.price ?? '',
        area: property.area ?? '',
        rooms: property.rooms ?? '',
        bathrooms: property.bathrooms ?? '',
        floors: property.floors ?? '',
        description: property.description ?? '',
        images: [],
    });

    const [previewUrls, setPreviewUrls] = useState([]);

    useEffect(() => {
        return () => {
            previewUrls.forEach((url) =>
                URL.revokeObjectURL(url)
            );
        };
    }, [previewUrls]);

    const inputClass =
        'w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200';

    const existingImages = Array.isArray(property.images)
        ? property.images
        : [];

    function getImageUrl(image) {
        const path =
            image?.image_path ??
            image?.path ??
            image?.url ??
            '';

        if (!path) {
            return null;
        }

        if (
            path.startsWith('http://') ||
            path.startsWith('https://')
        ) {
            return path;
        }

        if (path.startsWith('/')) {
            return path;
        }

        if (path.startsWith('storage/')) {
            return `/${path}`;
        }

        return `/storage/${path}`;
    }

    function handlePurposeChange(event) {
        const value = event.target.value;

        setData((current) => ({
            ...current,
            purpose: value,
            rent_period:
                value === 'rent'
                    ? current.rent_period || 'monthly'
                    : '',
        }));
    }

    function handleImagesChange(event) {
        const files = Array.from(
            event.target.files ?? []
        );

        previewUrls.forEach((url) =>
            URL.revokeObjectURL(url)
        );

        const urls = files.map((file) =>
            URL.createObjectURL(file)
        );

        setPreviewUrls(urls);
        setData('images', files);
    }

    function removeNewImage(index) {
        const files = [...data.images];
        const urls = [...previewUrls];

        if (urls[index]) {
            URL.revokeObjectURL(urls[index]);
        }

        files.splice(index, 1);
        urls.splice(index, 1);

        setData('images', files);
        setPreviewUrls(urls);
    }

    function submit(event) {
        event.preventDefault();

        post(
            `/owner/react-properties/${property.id}`,
            {
                preserveScroll: true,
                forceFormData: true,
            }
        );
        function deleteExistingImage(imageId) {
    if (
        !window.confirm(
            'هل أنت متأكد من حذف هذه الصورة؟'
        )
    ) {
        return;
    }

    router.delete(
        `/owner/react-properties/${property.id}/images/${imageId}`,
        {
            preserveScroll: true,
        }
    );
}
    }

    return (
        <>
            <Head
                title={`تعديل العقار ${property.id}`}
            />

            <div className="min-h-screen bg-slate-50">
                <Navbar user={auth.user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    <Link
                        href="/owner/react-properties"
                        className="mb-6 inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        <ArrowRight size={18} />
                        الرجوع إلى عقاراتي
                    </Link>

                    <header className="mb-6 rounded-3xl bg-slate-900 p-8 text-white shadow-lg">
                        <div className="flex items-center gap-4">
                            <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10">
                                <Building2 size={28} />
                            </div>

                            <div>
                                <p className="text-sm text-slate-300">
                                    إدارة العقارات
                                </p>

                                <h1 className="mt-1 text-3xl font-bold">
                                    تعديل العقار رقم{' '}
                                    {property.id}
                                </h1>
                            </div>
                        </div>
                    </header>

                    <form
                        onSubmit={submit}
                        className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
                    >
                        <div className="grid gap-6 sm:grid-cols-2">
                            <Field
                                label="نوع العقار"
                                error={errors.type}
                            >
                                <input
                                    value={data.type}
                                    onChange={(event) =>
                                        setData(
                                            'type',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                    required
                                />
                            </Field>

                            <Field
                                label="الغرض"
                                error={errors.purpose}
                            >
                                <select
                                    value={data.purpose}
                                    onChange={
                                        handlePurposeChange
                                    }
                                    className={inputClass}
                                    required
                                >
                                    <option value="sale">
                                        للبيع
                                    </option>

                                    <option value="rent">
                                        للإيجار
                                    </option>
                                </select>
                            </Field>

                            {data.purpose === 'rent' && (
                                <Field
                                    label="دورية الإيجار"
                                    error={
                                        errors.rent_period
                                    }
                                >
                                    <select
                                        value={
                                            data.rent_period
                                        }
                                        onChange={(event) =>
                                            setData(
                                                'rent_period',
                                                event.target
                                                    .value
                                            )
                                        }
                                        className={
                                            inputClass
                                        }
                                        required
                                    >
                                        <option value="monthly">
                                            شهري
                                        </option>

                                        <option value="yearly">
                                            سنوي
                                        </option>
                                    </select>
                                </Field>
                            )}

                            <Field
                                label="المدينة"
                                error={errors.city}
                            >
                                <input
                                    value={data.city}
                                    onChange={(event) =>
                                        setData(
                                            'city',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                    required
                                />
                            </Field>

                            <Field
                                label="العنوان"
                                error={errors.address}
                            >
                                <input
                                    value={data.address}
                                    onChange={(event) =>
                                        setData(
                                            'address',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                    required
                                />
                            </Field>

                            <Field
                                label={
                                    data.purpose === 'rent'
                                        ? 'قيمة الإيجار'
                                        : 'سعر البيع'
                                }
                                error={errors.price}
                            >
                                <div className="relative">
                                    <input
                                        type="number"
                                        min="1"
                                        step="1"
                                        value={data.price}
                                        onChange={(event) =>
                                            setData(
                                                'price',
                                                event.target
                                                    .value
                                            )
                                        }
                                        className={`${inputClass} pl-20`}
                                        required
                                    />

                                    <span className="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-500">
                                        ل.س
                                    </span>
                                </div>

                                {data.purpose ===
                                    'rent' && (
                                    <p className="mt-2 text-xs text-slate-500">
                                        القيمة حسب دورية
                                        الإيجار المختارة.
                                    </p>
                                )}
                            </Field>

                            <Field
                                label="المساحة بالمتر"
                                error={errors.area}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    value={data.area}
                                    onChange={(event) =>
                                        setData(
                                            'area',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </Field>

                            <Field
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
                            </Field>

                            <Field
                                label="عدد الحمامات"
                                error={errors.bathrooms}
                            >
                                <input
                                    type="number"
                                    min="0"
                                    value={
                                        data.bathrooms
                                    }
                                    onChange={(event) =>
                                        setData(
                                            'bathrooms',
                                            event.target.value
                                        )
                                    }
                                    className={inputClass}
                                />
                            </Field>

                            <Field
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
                            </Field>
                        </div>

                        <div className="mt-6">
                            <Field
                                label="الوصف"
                                error={errors.description}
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
                                    className={`${inputClass} resize-y`}
                                />
                            </Field>
                        </div>

                        {existingImages.length > 0 && (
                            <section className="mt-8">
                                <div className="mb-4">
                                    <h2 className="text-lg font-bold text-slate-900">
                                        الصور الحالية
                                    </h2>

                                    <p className="mt-1 text-sm text-slate-500">
                                        هذه الصور ستبقى محفوظة
                                        عند إضافة صور جديدة.
                                    </p>
                                </div>

                                <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                                    {existingImages.map(
                                        (image) => {
                                            const url =
                                                getImageUrl(
                                                    image
                                                );

                                            if (!url) {
                                                return null;
                                            }

                                            return (
                                                <div
                                                    key={
                                                        image.id ??
                                                        url
                                                    }
                                                    className="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100"
                                                >
                                                    <img
                                                        src={
                                                            url
                                                        }
                                                        alt="صورة العقار"
                                                        className="h-36 w-full object-cover"
                                                    />

    <button
        type="button"
        onClick={() =>
            deleteExistingImage(image.id)
        }
        className="absolute left-2 top-2 flex h-9 w-9 items-center justify-center rounded-full bg-red-600 text-white shadow transition hover:bg-red-700"
        title="حذف الصورة"
    >
        <X size={18} />
    </button>
                                                </div>
                                            );
                                        }
                                    )}
                                </div>
                            </section>
                        )}

                        <section className="mt-8">
                            <div className="mb-4">
                                <h2 className="text-lg font-bold text-slate-900">
                                    إضافة صور جديدة
                                </h2>

                                <p className="mt-1 text-sm text-slate-500">
                                    يمكنك اختيار عدة صور دفعة
                                    واحدة، بحد أقصى 10 صور.
                                </p>
                            </div>

                            <label className="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center transition hover:border-slate-400 hover:bg-slate-100">
                                <ImagePlus
                                    size={36}
                                    className="mb-3 text-slate-500"
                                />

                                <span className="font-bold text-slate-800">
                                    اختر صورًا لإضافتها
                                </span>

                                <span className="mt-1 text-sm text-slate-500">
                                    JPG / JPEG / PNG /
                                    WEBP
                                </span>

                                <input
                                    type="file"
                                    multiple
                                    accept="image/jpeg,image/png,image/webp"
                                    onChange={
                                        handleImagesChange
                                    }
                                    className="hidden"
                                />
                            </label>

                            {errors.images && (
                                <p className="mt-2 text-sm text-red-600">
                                    {errors.images}
                                </p>
                            )}

                            {Object.entries(errors)
                                .filter(([key]) =>
                                    key.startsWith(
                                        'images.'
                                    )
                                )
                                .map(([key, message]) => (
                                    <p
                                        key={key}
                                        className="mt-2 text-sm text-red-600"
                                    >
                                        {message}
                                    </p>
                                ))}

                            {previewUrls.length > 0 && (
                                <div className="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                                    {previewUrls.map(
                                        (url, index) => (
                                            <div
                                                key={url}
                                                className="relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-100"
                                            >
                                                <img
                                                    src={
                                                        url
                                                    }
                                                    alt={`صورة جديدة ${
                                                        index +
                                                        1
                                                    }`}
                                                    className="h-36 w-full object-cover"
                                                />

                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        removeNewImage(
                                                            index
                                                        )
                                                    }
                                                    className="absolute left-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-black/70 text-white transition hover:bg-black"
                                                    title="إزالة الصورة"
                                                >
                                                    <X
                                                        size={
                                                            17
                                                        }
                                                    />
                                                </button>
                                            </div>
                                        )
                                    )}
                                </div>
                            )}
                        </section>

                        <div className="mt-8 flex justify-end">
                            <button
                                type="submit"
                                disabled={processing}
                                className="flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-700 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <Save size={19} />

                                {processing
                                    ? 'جارٍ الحفظ...'
                                    : 'حفظ التعديلات'}
                            </button>
                        </div>
                    </form>
                </main>
            </div>
        </>
    );
}

function Field({
    label,
    error,
    children,
}) {
    return (
        <label className="block">
            <span className="mb-2 block text-sm font-semibold text-slate-700">
                {label}
            </span>

            {children}

            {error && (
                <span className="mt-2 block text-sm text-red-600">
                    {error}
                </span>
            )}
        </label>
    );
}