import React, { useMemo, useState } from 'react';
import { getPropertyImage } from '../../utils/propertyImage';
import {
    Head,
    Link,
} from '@inertiajs/react';

import {
    Bath,
    BedDouble,
    Building2,
    Eye,
    MapPin,
    Ruler,
    Search,
} from 'lucide-react';

import Navbar from '../../Components/Navbar';

const purposeLabels = {
    sale: 'للبيع',
    rent: 'للإيجار',
};

const purposeStyles = {
    sale: 'bg-emerald-100 text-emerald-700',
    rent: 'bg-blue-100 text-blue-700',
};

function PropertyCard({ property }) {
    const images = Array.isArray(property.images)
    ? property.images
    : [];

const mainImage =
    images.find((image) => image.is_main) ??
    images[0] ??
    null;

const imageUrl = mainImage?.image_path
    ? `/storage/${mainImage.image_path}`
    : null;
    return (
        <article className="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
            <div className="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br from-indigo-100 via-slate-100 to-blue-100">
                {imageUrl ? (
    <img
    src={getPropertyImage(property)}
    alt={property.type ?? 'صورة العقار'}
    className="h-48 w-full rounded-xl object-cover"
    onError={(event) => {
        event.currentTarget.onerror = null;
        event.currentTarget.src =
            '/images/properties/default.jpg';
    }}
/>
) : (
    <Building2 className="h-20 w-20 text-indigo-300" />
)}

                <span
                    className={`absolute right-4 top-4 rounded-full px-3 py-1.5 text-xs font-bold ${
                        purposeStyles[property.purpose] ??
                        'bg-slate-100 text-slate-700'
                    }`}
                >
                    {purposeLabels[property.purpose] ??
                        property.purpose ??
                        'غير محدد'}
                </span>

                <span className="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm">
                    {property.status ?? 'متاح'}
                </span>
            </div>

            <div className="p-5">
                <div className="flex items-start justify-between gap-4">
                    <div>
                        <p className="text-xs font-medium text-indigo-600">
                            العقار #{property.id}
                        </p>

                        <h2 className="mt-1 text-xl font-bold text-slate-900">
                            {property.type ?? 'عقار'}
                        </h2>
                    </div>

                    <div className="text-left">
                        <p className="text-xs text-slate-500">
                            السعر
                        </p>

                        <p className="mt-1 text-lg font-bold text-indigo-700">
                            {Number(
                                property.price ?? 0
                            ).toLocaleString('en-US')}
                        </p>

                        <p className="text-xs font-medium text-slate-500">
                            {property.currency ?? ''}
                        </p>
                    </div>
                </div>

                <div className="mt-4 flex items-start gap-2 text-sm text-slate-600">
                    <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-indigo-500" />

                    <span>
                        {property.city ?? 'مدينة غير محددة'}

                        {property.address
                            ? `، ${property.address}`
                            : ''}
                    </span>
                </div>

                <div className="mt-5 grid grid-cols-3 gap-2">
                    <div className="rounded-xl bg-slate-50 p-3 text-center">
                        <Ruler className="mx-auto h-5 w-5 text-indigo-500" />

                        <p className="mt-1 text-sm font-bold text-slate-800">
                            {property.area ?? 0}
                        </p>

                        <p className="text-xs text-slate-500">
                            م²
                        </p>
                    </div>

                    <div className="rounded-xl bg-slate-50 p-3 text-center">
                        <BedDouble className="mx-auto h-5 w-5 text-indigo-500" />

                        <p className="mt-1 text-sm font-bold text-slate-800">
                            {property.rooms ?? 0}
                        </p>

                        <p className="text-xs text-slate-500">
                            غرف
                        </p>
                    </div>

                    <div className="rounded-xl bg-slate-50 p-3 text-center">
                        <Bath className="mx-auto h-5 w-5 text-indigo-500" />

                        <p className="mt-1 text-sm font-bold text-slate-800">
                            {property.bathrooms ?? 0}
                        </p>

                        <p className="text-xs text-slate-500">
                            حمام
                        </p>
                    </div>
                </div>

                {property.description && (
                    <p className="mt-4 line-clamp-2 text-sm leading-7 text-slate-500">
                        {property.description}
                    </p>
                )}

                <Link
                    href={`/react-properties/${property.id}`}
                    className="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600"
                >
                    <Eye className="h-5 w-5" />

                    عرض التفاصيل
                </Link>
            </div>
        </article>
    );
}

export default function Index({
    properties,
}) {
    const propertyItems =
        properties?.data ??
        properties ??
        [];

    const [search, setSearch] = useState('');
    const [purpose, setPurpose] = useState('all');

    const filteredProperties = useMemo(() => {
        const normalizedSearch =
            search.trim().toLowerCase();

        return propertyItems.filter((property) => {
            const matchesPurpose =
                purpose === 'all' ||
                property.purpose === purpose;

            const searchableText = [
                property.type,
                property.city,
                property.address,
                property.description,
            ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();

            const matchesSearch =
                normalizedSearch === '' ||
                searchableText.includes(normalizedSearch);

            return matchesPurpose && matchesSearch;
        });
    }, [propertyItems, purpose, search]);

    return (
        <>
            <Head title="العقارات" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50"
            >
                <section className="border-b border-slate-200 bg-white py-12">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="max-w-3xl">
                            <p className="text-sm font-bold text-indigo-600">
                                عقارات برو
                            </p>

                            <h1 className="mt-2 text-4xl font-bold text-slate-900">
                                ابحث عن العقار المناسب
                            </h1>

                            <p className="mt-3 leading-8 text-slate-500">
                                تصفح العقارات المتاحة للبيع
                                والإيجار واختر العقار الذي
                                يناسب احتياجاتك.
                            </p>
                        </div>

                        <div className="mt-8 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 md:flex-row">
                            <div className="relative flex-1">
                                <Search className="absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />

                                <input
                                    type="search"
                                    value={search}
                                    onChange={(event) =>
                                        setSearch(
                                            event.target.value
                                        )
                                    }
                                    placeholder="ابحث بالنوع أو المدينة أو العنوان..."
                                    className="w-full rounded-xl border border-slate-300 bg-white py-3.5 pr-12 pl-4 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                />
                            </div>

                            <select
                                value={purpose}
                                onChange={(event) =>
                                    setPurpose(
                                        event.target.value
                                    )
                                }
                                className="rounded-xl border border-slate-300 bg-white px-5 py-3.5 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >
                                <option value="all">
                                    بيع وإيجار
                                </option>

                                <option value="sale">
                                    للبيع
                                </option>

                                <option value="rent">
                                    للإيجار
                                </option>
                            </select>
                        </div>
                    </div>
                </section>

                <section className="py-10">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="mb-7 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 className="text-2xl font-bold text-slate-900">
                                    العقارات المتاحة
                                </h2>

                                <p className="mt-1 text-sm text-slate-500">
                                    تم العثور على{' '}
                                    <span className="font-bold text-indigo-600">
                                        {
                                            filteredProperties.length
                                        }
                                    </span>{' '}
                                    عقار
                                </p>
                            </div>

                            {(search ||
                                purpose !== 'all') && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setSearch('');
                                        setPurpose('all');
                                    }}
                                    className="w-fit rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                                >
                                    مسح التصفية
                                </button>
                            )}
                        </div>

                        {filteredProperties.length === 0 ? (
                            <div className="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center">
                                <Building2 className="mx-auto h-14 w-14 text-slate-300" />

                                <h3 className="mt-4 text-xl font-bold text-slate-800">
                                    لا توجد عقارات مطابقة
                                </h3>

                                <p className="mt-2 text-slate-500">
                                    جرّب تغيير كلمات البحث أو
                                    نوع العملية.
                                </p>
                            </div>
                        ) : (
                            <div className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                                {filteredProperties.map(
                                    (property) => (
                                        <PropertyCard
                                            key={property.id}
                                            property={property}
                                        />
                                    )
                                )}
                            </div>
                        )}

                        {properties?.links?.length > 3 &&
                            !search &&
                            purpose === 'all' && (
                                <nav className="mt-10 flex flex-wrap justify-center gap-2">
                                    {properties.links.map(
                                        (link, index) => (
                                            <Link
                                                key={index}
                                                href={
                                                    link.url ??
                                                    '#'
                                                }
                                                className={`rounded-lg border px-4 py-2 text-sm ${
                                                    link.active
                                                        ? 'border-indigo-600 bg-indigo-600 text-white'
                                                        : 'border-slate-300 bg-white text-slate-600 hover:bg-slate-100'
                                                } ${
                                                    !link.url
                                                        ? 'pointer-events-none opacity-40'
                                                        : ''
                                                }`}
                                                dangerouslySetInnerHTML={{
                                                    __html:
                                                        link.label,
                                                }}
                                            />
                                        )
                                    )}
                                </nav>
                            )}
                    </div>
                </section>
            </main>
        </>
    );
}