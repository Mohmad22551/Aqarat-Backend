import {
    Head,
    Link,
    router,
    usePage,
} from '@inertiajs/react';

import {
    Building2,
    Heart,
    MapPin,
    Trash2,
} from 'lucide-react';

import Navbar from '../../../Components/Navbar';
import { getPropertyImage } from '../../../utils/propertyImage';

export default function Index({
    properties,
}) {
    const { flash = {} } = usePage().props;

    const propertyItems =
        properties?.data ?? [];

    const removeFavorite = (propertyId) => {
        router.delete(
            `/user/react-favorites/${propertyId}`,
            {
                preserveScroll: true,
            }
        );
    };

    return (
        <>
            <Head title="مفضلتي" />

            <Navbar />

            <main
                dir="rtl"
                className="min-h-screen bg-slate-50 py-10"
            >
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                    <header className="mb-8 rounded-3xl bg-gradient-to-l from-indigo-700 to-violet-600 p-8 text-white shadow-lg">
                        <div className="flex items-center gap-4">
                            <div className="rounded-2xl bg-white/15 p-4">
                                <Heart
                                    className="h-8 w-8"
                                    fill="currentColor"
                                />
                            </div>

                            <div>
                                <p className="text-sm text-indigo-100">
                                    حساب المستخدم
                                </p>

                                <h1 className="mt-1 text-3xl font-bold">
                                    مفضلتي
                                </h1>

                                <p className="mt-2 text-indigo-100">
                                    العقارات التي قمت بحفظها للرجوع إليها لاحقاً.
                                </p>
                            </div>
                        </div>
                    </header>

                    {flash?.success && (
                        <div className="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 font-semibold text-emerald-700">
                            {flash.success}
                        </div>
                    )}

                    {propertyItems.length === 0 ? (
                        <div className="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center">
                            <Heart className="mx-auto h-14 w-14 text-slate-300" />

                            <h2 className="mt-5 text-xl font-bold text-slate-900">
                                لا توجد عقارات في المفضلة
                            </h2>

                            <p className="mt-2 text-slate-500">
                                تصفح العقارات واضغط على زر القلب لحفظ العقار.
                            </p>

                            <Link
                                href="/react-properties"
                                className="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white transition hover:bg-indigo-700"
                            >
                                <Building2 className="h-5 w-5" />
                                تصفح العقارات
                            </Link>
                        </div>
                    ) : (
                        <section className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                            {propertyItems.map((property) => {
                                const imageUrl =
                                    getPropertyImage(property);

                                return (
                                    <article
                                        key={property.id}
                                        className="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg"
                                    >
                                        <div className="relative h-56 bg-slate-200">
                                            {imageUrl ? (
                                                <img
                                                    src={imageUrl}
                                                    alt={property.type}
                                                    className="h-full w-full object-cover"
                                                />
                                            ) : (
                                                <div className="flex h-full items-center justify-center text-slate-400">
                                                    <Building2 className="h-14 w-14" />
                                                </div>
                                            )}

                                            <button
                                                type="button"
                                                onClick={() =>
                                                    removeFavorite(property.id)
                                                }
                                                title="إزالة من المفضلة"
                                                className="absolute left-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white text-rose-600 shadow transition hover:bg-rose-600 hover:text-white"
                                            >
                                                <Trash2 className="h-5 w-5" />
                                            </button>
                                        </div>

                                        <div className="p-5">
                                            <div className="flex items-center justify-between gap-3">
                                                <h2 className="text-xl font-bold text-slate-900">
                                                    {property.type}
                                                </h2>

                                                <span className="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                                                    {property.purpose === 'rent'
                                                        ? 'للإيجار'
                                                        : 'للبيع'}
                                                </span>
                                            </div>

                                            <div className="mt-4 flex items-start gap-2 text-slate-500">
                                                <MapPin className="mt-0.5 h-5 w-5 shrink-0" />

                                                <span>
                                                    {property.city}
                                                    {property.address
                                                        ? ` - ${property.address}`
                                                        : ''}
                                                </span>
                                            </div>

                                            <p className="mt-5 text-2xl font-extrabold text-indigo-700">
                                                {Number(
                                                    property.price ?? 0
                                                ).toLocaleString('ar-SY')}

                                                <span className="mr-2 text-sm">
                                                    {property.currency}
                                                </span>
                                            </p>

                                            <Link
                                                href={`/react-properties/${property.id}`}
                                                className="mt-5 flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-3 font-bold text-white transition hover:bg-indigo-700"
                                            >
                                                عرض تفاصيل العقار
                                            </Link>
                                        </div>
                                    </article>
                                );
                            })}
                        </section>
                    )}

                    {properties?.links?.length > 3 && (
                        <nav className="mt-10 flex flex-wrap justify-center gap-2">
                            {properties.links.map(
                                (link, index) => (
                                    <Link
                                        key={index}
                                        href={link.url ?? '#'}
                                        preserveScroll
                                        className={`rounded-xl border px-4 py-2 ${
                                            link.active
                                                ? 'border-indigo-600 bg-indigo-600 text-white'
                                                : 'border-slate-300 bg-white text-slate-600'
                                        } ${
                                            !link.url
                                                ? 'pointer-events-none opacity-40'
                                                : ''
                                        }`}
                                        dangerouslySetInnerHTML={{
                                            __html: link.label,
                                        }}
                                    />
                                )
                            )}
                        </nav>
                    )}
                </div>
            </main>
        </>
    );
}