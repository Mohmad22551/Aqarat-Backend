import { Head, Link, useForm } from '@inertiajs/react';
import { useState } from 'react';
import Navbar from '../../Components/Navbar';
import FavoriteButton from '../../Components/FavoriteButton';
export default function Show({ property, auth = {} }) {
    const user = auth.user;
    const propertyImages = Array.isArray(property?.images)
        ? property.images
        : [];

    const normalizeImageUrl = (image) => {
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
    };

    const imageUrls = propertyImages
        .map(normalizeImageUrl)
        .filter(Boolean);

    const fallbackImageUrl =
        property?.image_url ?? null;

    const [selectedImage, setSelectedImage] =
        useState(
            imageUrls[0] ??
            fallbackImageUrl ??
            null
        );
    const {
        data,
        setData,
        post,
        processing,
        errors,
        reset,
    } = useForm({
        property_id: property.id,
        phone: auth?.user?.phone ?? '',
        message: '',
    });

    const submitInquiry = (event) => {
        event.preventDefault();

        post(`/properties/${property.id}/inquiries`, {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    };

    const availableStatuses = [
        'متاح',
        'متاح للإيجار',
        'متاح للبيع',
        'available',
    ];

    const canSendInquiry =
        user &&
        user.role === 'user' &&
        Number(user.id) !== Number(property.user_id) &&
        availableStatuses.includes(property.status);
    const isOwner =
        user &&
        user.role === 'owner' &&
        Number(user.id) === Number(property.user_id);

    return (
        <>
            <Head title={`العقار رقم ${property.id}`} />

            <div className="min-h-screen bg-slate-50">
                <Navbar user={user} />

                <main
                    dir="rtl"
                    className="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
                >
                    <div className="mb-6">
                        <Link
                            href="/react-properties"
                            className="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                        >
                            الرجوع إلى العقارات
                        </Link>
                    </div>

                    <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
                        <div className="lg:col-span-2 space-y-6">
                            <section className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                                {selectedImage ? (
                                    <>
                                        <div className="h-[420px] w-full overflow-hidden bg-slate-100">
                                            <img
                                                src={selectedImage}
                                                alt={
                                                    property?.type ||
                                                    'صورة العقار'
                                                }
                                                className="h-full w-full object-cover"
                                            />
                                        </div>

                                        {imageUrls.length > 1 && (
                                            <div className="flex gap-3 overflow-x-auto border-t border-slate-200 bg-white p-4">
                                                {imageUrls.map(
                                                    (url, index) => (
                                                        <button
                                                            key={`${url}-${index}`}
                                                            type="button"
                                                            onClick={() =>
                                                                setSelectedImage(
                                                                    url
                                                                )
                                                            }
                                                            className={`h-20 w-28 flex-none overflow-hidden rounded-xl border-2 transition ${
                                                                selectedImage ===
                                                                url
                                                                    ? 'border-slate-900'
                                                                    : 'border-transparent hover:border-slate-300'
                                                            }`}
                                                        >
                                                            <img
                                                                src={url}
                                                                alt={`صورة العقار ${
                                                                    index + 1
                                                                }`}
                                                                className="h-full w-full object-cover"
                                                            />
                                                        </button>
                                                    )
                                                )}
                                            </div>
                                        )}
                                    </>
                                ) : (
                                    <div className="flex min-h-[320px] items-center justify-center bg-slate-200 text-slate-500">
                                        لا توجد صورة حالياً
                                    </div>
                                )}
                                <div className="p-6">
                                    <div className="mb-4 flex flex-wrap items-center gap-3">
                                        <span className="rounded-full bg-slate-900 px-4 py-1.5 text-sm font-semibold text-white">
                                            {property.type}
                                        </span>

                                        <span className="rounded-full bg-blue-100 px-4 py-1.5 text-sm font-semibold text-blue-700">
                                            {property.purpose === 'rent'
                                                ? 'للإيجار'
                                                : property.purpose === 'sale'
                                                    ? 'للبيع'
                                                    : property.purpose}
                                        </span>

                                        <span className="rounded-full bg-emerald-100 px-4 py-1.5 text-sm font-semibold text-emerald-700">
                                            {property.status}
                                        </span>
                                    </div>

                                    <h1 className="mb-2 text-3xl font-bold text-slate-900">
                                        {property.type}
                                    </h1>

                                    <p className="text-slate-600">
                                        {property.city} - {property.address}
                                    </p>

                                    <div className="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
                                        <InfoBox
                                            label="المساحة"
                                            value={`${property.area ?? '-'} م²`}
                                        />
                                        <InfoBox
                                            label="عدد الغرف"
                                            value={property.rooms ?? '-'}
                                        />
                                        <InfoBox
                                            label="عدد الحمامات"
                                            value={property.bathrooms ?? '-'}
                                        />
                                        <InfoBox
                                            label="عدد الطوابق"
                                            value={property.floors ?? '-'}
                                        />
                                    </div>
                                </div>
                            </section>

                            <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <h2 className="mb-4 text-xl font-bold text-slate-900">
                                    الوصف
                                </h2>

                                <p className="leading-8 text-slate-700">
                                    {property.description || 'لا يوجد وصف لهذا العقار.'}
                                </p>
                            </section>
                        </div>

                        <div className="space-y-6">
                            <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <p className="mb-2 text-sm text-slate-500">
                                    السعر
                                </p>

                                <h2 className="text-3xl font-extrabold text-slate-900">
                                    {Number(property.price || 0).toLocaleString()}{' '}
                                    {property.currency || 'USD'}
                                </h2>
                                <div className="mt-5">
                                    <FavoriteButton
                                        propertyId={property.id}
                                        initialFavorite={property.is_favorite}
                                        user={user}
                                    />
                                </div>

                                <div className="mt-6 space-y-3 text-sm text-slate-700">
                                    <div className="flex items-center justify-between border-b pb-2">
                                        <span>المدينة</span>
                                        <span className="font-semibold">
                                            {property.city}
                                        </span>
                                    </div>

                                    <div className="flex items-center justify-between border-b pb-2">
                                        <span>العنوان</span>
                                        <span className="font-semibold">
                                            {property.address}
                                        </span>
                                    </div>

                                    <div className="flex items-center justify-between border-b pb-2">
                                        <span>الغرض</span>
                                        <span className="font-semibold">
                                            {property.purpose === 'rent'
                                                ? 'إيجار'
                                                : property.purpose === 'sale'
                                                    ? 'بيع'
                                                    : property.purpose}
                                        </span>
                                    </div>

                                    <div className="flex items-center justify-between">
                                        <span>الحالة</span>
                                        <span className="font-semibold">
                                            {property.status}
                                        </span>
                                    </div>
                                </div>
                                {auth.user?.role === 'owner' &&
                                    Number(auth.user.id) === Number(property.user_id) && (
                                        <Link
                                            href={`/owner/react-properties/${property.id}/edit`}
                                            className="rounded-xl bg-slate-900 px-5 py-3 font-semibold text-white"
                                        >
                                            تعديل العقار
                                        </Link>
                                    )}
                            </section>

                            <section className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <h2 className="mb-4 text-xl font-bold text-slate-900">
                                    مهتم بهذا العقار؟
                                </h2>

                                {canSendInquiry ? (
                                    <form
                                        onSubmit={submitInquiry}
                                        className="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                                    >
                                        <div>
                                            <label
                                                htmlFor="phone"
                                                className="mb-2 block text-sm font-bold text-slate-700"
                                            >
                                                رقم التواصل
                                            </label>

                                            <input
                                                id="phone"
                                                name="phone"
                                                type="tel"
                                                value={data.phone}
                                                onChange={(event) =>
                                                    setData('phone', event.target.value)
                                                }
                                                placeholder="مثال: 0999999999"
                                                required
                                                className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                            />

                                            {errors.phone && (
                                                <p className="mt-2 text-sm font-bold text-red-600">
                                                    {errors
                                                        .phone}
                                                </p>
                                            )}
                                        </div>
                                        <div>
                                            <label
                                                htmlFor="message"
                                                className="mb-2 block text-sm font-bold text-slate-700"
                                            >
                                                رسالتك إلى مالك العقار
                                            </label>

                                            <textarea
                                                id="message"
                                                value={data.message}
                                                onChange={(event) =>
                                                    setData('message', event.target.value)
                                                }
                                                rows={5}
                                                placeholder="اكتب طلبك أو استفسارك عن العقار..."
                                                className="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                            />

                                            {errors.message && (
                                                <p className="mt-2 text-sm font-semibold text-red-600">
                                                    {errors.message}
                                                </p>
                                            )}
                                        </div>

                                        <button
                                            type="submit"
                                            disabled={processing}
                                            className="w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                                        >
                                            {processing
                                                ? 'جاري الإرسال...'
                                                : 'إرسال طلب اهتمام'}
                                        </button>
                                    </form>
                                ) : !user ? (
                                    <p className="leading-7 text-slate-700">
                                        يجب تسجيل الدخول لإرسال طلب اهتمام.
                                    </p>
                                ) : user.role !== 'user' ? (
                                    <p className="leading-7 text-slate-700">
                                        إرسال طلبات الاهتمام متاح للمستخدم العادي فقط.
                                    </p>
                                ) : Number(user.id) === Number(property.user_id) ? (
                                    <p className="leading-7 text-slate-700">
                                        لا يمكنك إرسال طلب على عقارك.
                                    </p>
                                ) : !availableStatuses.includes(property.status) ? (
                                    <p className="leading-7 text-slate-700">
                                        هذا العقار غير متاح حالياً.
                                    </p>
                                ) : null}
                            </section>
                        </div>
                    </div>
                </main>
            </div>
        </>
    );
}

function InfoBox({ label, value }) {
    return (
        <div className="rounded-2xl bg-slate-100 p-4 text-center">
            <p className="mb-1 text-sm text-slate-500">{label}</p>
            <p className="text-lg font-bold text-slate-900">{value}</p>
        </div>
    );
}