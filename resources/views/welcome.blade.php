@extends('layouts.app')

@section('content')

<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --secondary: #7c3aed;
        --blue: #2563eb;
        --dark: #0f172a;
        --muted: #64748b;
        --border: #e2e8f0;
        --light: #f8fafc;
    }

    .home-page {
        background: #f8fafc;
        min-height: 100vh;
    }

    /* =========================
       Hero
    ========================== */

    .hero-section {
        position: relative;
        min-height: 670px;

        display: flex;
        align-items: center;

        overflow: hidden;

        background:
            linear-gradient(
                rgba(15, 23, 42, 0.72),
                rgba(30, 41, 59, 0.70)
            ),
            url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1800&q=85')
            center / cover no-repeat;
    }

    .hero-section::after {
        content: "";
        position: absolute;
        inset: 0;

        background:
            radial-gradient(
                circle at 70% 40%,
                rgba(99, 102, 241, 0.18),
                transparent 35%
            );

        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 2;

        width: 100%;
        max-width: 1180px;

        margin: auto;
        padding: 75px 22px;

        text-align: center;
        color: white;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        margin-bottom: 20px;

        padding: 9px 17px;

        border-radius: 999px;

        background: rgba(255, 255, 255, 0.12);

        border: 1px solid rgba(255, 255, 255, 0.18);

        backdrop-filter: blur(8px);

        font-size: 14px;
        font-weight: 700;
    }

    .hero-title {
        max-width: 900px;
        margin: auto;

        font-size: clamp(40px, 6vw, 72px);
        font-weight: 900;
        line-height: 1.25;

        text-shadow:
            0 8px 30px
            rgba(0, 0, 0, 0.25);
    }

    .hero-description {
        max-width: 700px;

        margin:
            22px auto 38px;

        color: rgba(255, 255, 255, 0.88);

        font-size: 20px;
        line-height: 1.9;
    }

    /* =========================
       Search
    ========================== */

    .search-card {
        max-width: 1050px;

        margin: auto;

        padding: 18px;

        border-radius: 24px;

        background:
            rgba(255, 255, 255, 0.97);

        box-shadow:
            0 25px 60px
            rgba(15, 23, 42, 0.30);

        backdrop-filter: blur(10px);
    }

    .search-grid {
        display: grid;

        grid-template-columns:
            2fr
            1.25fr
            1.25fr
            auto;

        gap: 12px;
    }

    .search-field {
        position: relative;
    }

    .search-field-icon {
        position: absolute;

        right: 16px;
        top: 50%;

        transform: translateY(-50%);

        color: #6366f1;

        z-index: 5;
    }

    .search-control {
        width: 100%;
        height: 58px;

        border:
            1px solid #cbd5e1;

        border-radius: 15px;

        padding:
            10px
            47px
            10px
            15px;

        background: #f8fafc;

        color: #334155;

        font-size: 15px;

        outline: none;

        transition: 0.2s ease;
    }

    select.search-control {
        cursor: pointer;
    }

    .search-control:focus {
        background: white;

        border-color: #6366f1;

        box-shadow:
            0 0 0 4px
            rgba(99, 102, 241, 0.11);
    }

    .search-button {
        min-width: 145px;
        height: 58px;

        border: 0;
        border-radius: 15px;

        padding: 0 25px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;

        color: white;

        font-weight: 800;
        font-size: 16px;

        background:
            linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );

        box-shadow:
            0 10px 24px
            rgba(79, 70, 229, 0.25);

        transition: 0.25s ease;
    }

    .search-button:hover {
        transform: translateY(-2px);

        box-shadow:
            0 14px 30px
            rgba(79, 70, 229, 0.35);
    }

    /* =========================
       Properties
    ========================== */

    .properties-section {
        padding: 75px 20px 90px;
    }

    .properties-container {
        max-width: 1180px;
        margin: auto;
    }

    .section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;

        margin-bottom: 34px;
    }

    .section-small-title {
        color: #6366f1;

        font-size: 14px;
        font-weight: 800;

        margin-bottom: 7px;
    }

    .section-heading h2 {
        margin: 0;

        color: #0f172a;

        font-size: 32px;
        font-weight: 900;
    }

    .section-heading p {
        margin: 8px 0 0;

        color: #64748b;
    }

    .all-properties-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        color: #4f46e5;

        font-weight: 800;

        text-decoration: none;
    }

    .all-properties-link:hover {
        color: #7c3aed;
    }

    .properties-grid {
        display: grid;

        grid-template-columns:
            repeat(3, minmax(0, 1fr));

        gap: 24px;
    }

    .property-card {
        overflow: hidden;

        border:
            1px solid #e2e8f0;

        border-radius: 24px;

        background: white;

        box-shadow:
            0 8px 26px
            rgba(15, 23, 42, 0.06);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease;
    }

    .property-card:hover {
        transform: translateY(-6px);

        box-shadow:
            0 18px 40px
            rgba(15, 23, 42, 0.12);
    }

    .property-image-wrapper {
        position: relative;

        height: 250px;

        overflow: hidden;

        background: #e2e8f0;
    }

    .property-image {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;

        transition:
            transform 0.4s ease;
    }

    .property-card:hover .property-image {
        transform: scale(1.04);
    }

    .property-placeholder {
        height: 100%;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #94a3b8;

        background:
            linear-gradient(
                135deg,
                #f1f5f9,
                #e2e8f0
            );
    }

    .property-placeholder-content {
        text-align: center;
    }

    .property-status {
        position: absolute;

        top: 16px;
        right: 16px;

        z-index: 3;

        padding: 8px 14px;

        border-radius: 999px;

        color: white;

        font-size: 13px;
        font-weight: 800;

        background:
            linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );

        box-shadow:
            0 5px 15px
            rgba(15, 23, 42, 0.20);
    }

    .property-price-overlay {
        position: absolute;

        right: 0;
        left: 0;
        bottom: 0;

        padding: 45px 20px 18px;

        background:
            linear-gradient(
                transparent,
                rgba(15, 23, 42, 0.90)
            );
    }

    .property-price {
        margin: 0;

        color: white;

        font-size: 23px;
        font-weight: 900;
    }

    .property-price span {
        font-size: 13px;
        font-weight: 500;

        color: rgba(255, 255, 255, 0.85);
    }

    .property-body {
        padding: 23px;
    }

    .property-type {
        margin-bottom: 9px;

        color: #0f172a;

        font-size: 20px;
        font-weight: 900;
    }

    .property-location {
        min-height: 43px;

        display: flex;
        align-items: flex-start;
        gap: 7px;

        color: #64748b;

        font-size: 14px;
        line-height: 1.7;
    }

    .property-location i {
        margin-top: 5px;

        color: #6366f1;
    }

    .property-features {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;

        margin-top: 20px;
        padding-top: 18px;

        border-top:
            1px solid #e2e8f0;

        color: #475569;

        font-size: 13px;
        font-weight: 700;
    }

    .property-feature {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .property-feature i {
        color: #6366f1;
    }

    .property-footer {
        padding:
            0 23px 23px;
    }

    .details-button {
        width: 100%;

        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        padding: 12px 18px;

        border:
            1px solid #c7d2fe;

        border-radius: 14px;

        color: #4f46e5;

        background: #eef2ff;

        font-weight: 800;

        text-decoration: none;

        transition: 0.2s ease;
    }

    .details-button:hover {
        color: white;

        border-color: #4f46e5;

        background:
            linear-gradient(
                135deg,
                #4f46e5,
                #7c3aed
            );
    }

    /* =========================
       Empty state
    ========================== */

    .empty-state {
        grid-column: 1 / -1;

        padding: 60px 25px;

        text-align: center;

        border:
            1px dashed #cbd5e1;

        border-radius: 24px;

        background: white;
    }

    .empty-icon {
        width: 80px;
        height: 80px;

        margin:
            0 auto 18px;

        border-radius: 24px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #eef2ff;

        color: #6366f1;

        font-size: 32px;
    }

    .empty-state h3 {
        color: #0f172a;
        font-weight: 900;
    }

    .empty-state p {
        color: #64748b;
    }

    /* =========================
       Responsive
    ========================== */

    @media (max-width: 992px) {
        .search-grid {
            grid-template-columns:
                1fr 1fr;
        }

        .search-button {
            width: 100%;
        }

        .properties-grid {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .hero-section {
            min-height: auto;
        }

        .hero-content {
            padding:
                65px 16px;
        }

        .hero-title {
            font-size: 39px;
        }

        .hero-description {
            font-size: 17px;
        }

        .search-grid {
            grid-template-columns: 1fr;
        }

        .properties-grid {
            grid-template-columns: 1fr;
        }

        .section-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="home-page">

    {{-- =========================
         Hero
    ========================== --}}
    <section class="hero-section">

        <div class="hero-content">

            <div class="hero-badge">
                <i class="fas fa-house"></i>

                منصة عقارية متكاملة
            </div>

            <h1 class="hero-title">
                اكتشف بيت أحلامك اليوم
            </h1>

            <p class="hero-description">
                استعرض العقارات المتاحة للبيع والإيجار
                وابحث عن الخيار الأنسب لك بسهولة.
            </p>

            {{-- البحث --}}
            <div class="search-card">

                <form
                    action="{{ route('properties.search') }}"
                    method="GET"
                >

                    <div class="search-grid">

                        {{-- المدينة --}}
                        <div class="search-field">

                            <i class="fas fa-map-marker-alt search-field-icon"></i>

                            <input
                                type="text"
                                name="city"
                                class="search-control"
                                placeholder="أين تريد أن تسكن؟"
                                value="{{ request('city') }}"
                            >

                        </div>

                        {{-- نوع العقار --}}
                        <div class="search-field">

                            <i class="fas fa-building search-field-icon"></i>

                            <select
                                name="type"
                                class="search-control"
                            >

                                <option value="">
                                    نوع العقار
                                </option>

                                <option
                                    value="شقة"
                                    {{ request('type') === 'شقة' ? 'selected' : '' }}
                                >
                                    شقة
                                </option>

                                <option
                                    value="فيلا"
                                    {{ request('type') === 'فيلا' ? 'selected' : '' }}
                                >
                                    فيلا
                                </option>

                                <option
                                    value="أرض"
                                    {{ request('type') === 'أرض' ? 'selected' : '' }}
                                >
                                    أرض
                                </option>

                                <option
                                    value="مكتب"
                                    {{ request('type') === 'مكتب' ? 'selected' : '' }}
                                >
                                    مكتب
                                </option>

                                <option
                                    value="محل"
                                    {{ request('type') === 'محل' ? 'selected' : '' }}
                                >
                                    محل
                                </option>

                            </select>

                        </div>

                        {{-- أقصى سعر --}}
                        <div class="search-field">

                            <i class="fas fa-coins search-field-icon"></i>

                            <input
                                type="number"
                                name="max_price"
                                class="search-control"
                                placeholder="أقصى سعر"
                                value="{{ request('max_price') }}"
                            >

                        </div>

                        <button
                            type="submit"
                            class="search-button"
                        >

                            <i class="fas fa-search"></i>

                            بحث

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>


    {{-- =========================
         أحدث العقارات
    ========================== --}}
    <section class="properties-section">

        <div class="properties-container">

            <div class="section-heading">

                <div>

                    <div class="section-small-title">
                        أحدث العروض
                    </div>

                    <h2>
                        أحدث العقارات
                    </h2>

                    <p>
                        تصفح أحدث العقارات المضافة إلى المنصة.
                    </p>

                </div>

                <a
                    href="{{ route('react.properties.index') }}"
                    class="all-properties-link"
                >
                    عرض جميع العقارات

                    <i class="fas fa-arrow-left"></i>
                </a>

            </div>

            <div class="properties-grid">

                @forelse($latestProperties as $property)

                    @php
                        $propertyImage = $property->images
                            ->sortByDesc('is_main')
                            ->sortBy('sort_order')
                            ->first();

                        $imageUrl = $propertyImage
                            ? asset(
                                'storage/' .
                                ltrim(
                                    $propertyImage->image_path,
                                    '/'
                                )
                            )
                            : null;
                    @endphp

                    <article class="property-card">

                        <div class="property-image-wrapper">

                            <span class="property-status">
                                {{ $property->status }}
                            </span>

                            @if ($imageUrl)

                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $property->type }} في {{ $property->city }}"
                                    class="property-image"

                                    onerror="
                                        this.style.display='none';
                                        this.nextElementSibling.style.display='flex';
                                    "
                                >

                                <div
                                    class="property-placeholder"
                                    style="display: none;"
                                >

                                    <div class="property-placeholder-content">

                                        <i class="fas fa-building fa-3x mb-2"></i>

                                        <div>
                                            تعذر تحميل الصورة
                                        </div>

                                    </div>

                                </div>

                            @else

                                <div class="property-placeholder">

                                    <div class="property-placeholder-content">

                                        <i class="fas fa-building fa-3x mb-2"></i>

                                        <div>
                                            لا توجد صورة
                                        </div>

                                    </div>

                                </div>

                            @endif

                            <div class="property-price-overlay">

                                <p class="property-price">

                                    {{ number_format($property->price) }}

                                    <span>
                                        {{ $property->currency ?? 'ل.س' }}
                                    </span>

                                </p>

                            </div>

                        </div>


                        <div class="property-body">

                            <h3 class="property-type">

                                {{ $property->type }}

                                في

                                {{ $property->city }}

                            </h3>

                            <div class="property-location">

                                <i class="fas fa-map-marker-alt"></i>

                                <span>
                                    {{ \Illuminate\Support\Str::limit(
                                        $property->address,
                                        55
                                    ) }}
                                </span>

                            </div>


                            <div class="property-features">

                                <span class="property-feature">

                                    <i class="fas fa-vector-square"></i>

                                    {{ $property->area ?? '-' }} م²

                                </span>


                                @if($property->rooms)

                                    <span class="property-feature">

                                        <i class="fas fa-bed"></i>

                                        {{ $property->rooms }}

                                    </span>

                                @endif


                                @if($property->bathrooms)

                                    <span class="property-feature">

                                        <i class="fas fa-bath"></i>

                                        {{ $property->bathrooms }}

                                    </span>

                                @endif

                            </div>

                        </div>


                        <div class="property-footer">

                            <a
                                href="{{ route(
                                    'react.properties.show',
                                    $property->id
                                ) }}"
                                class="details-button"
                            >

                                عرض التفاصيل

                                <i class="fas fa-chevron-left"></i>

                            </a>

                        </div>

                    </article>

                @empty

                    <div class="empty-state">

                        <div class="empty-icon">
                            <i class="fas fa-house"></i>
                        </div>

                        <h3>
                            لا توجد عقارات حالياً
                        </h3>

                        <p>
                            سيتم عرض أحدث العقارات هنا
                            عند إضافتها إلى المنصة.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</div>

@endsection