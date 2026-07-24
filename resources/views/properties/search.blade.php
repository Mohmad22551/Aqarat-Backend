@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- رأس الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary">نتائج البحث</h2>
            <p class="text-muted">تم العثور على ({{ $properties->total() }}) عقار مطابق لخياراتك.</p>
        </div>
        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">عرض كل العقارات</a>
    </div>

    <!-- شبكة عرض العقارات (Grid) -->
    @if($properties->count() > 0)
        <div class="row g-4">
            @foreach($properties as $property)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <!-- صورة العقار الرئيسية -->
                        <div class="position-relative" style="height: 220px;">
                            @if($property->images->count() > 0)
                                <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" 
                                     class="w-100 h-100 object-fit-cover" 
                                     alt="{{ $property->title }}">
                            @else
                                <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-muted">
                                    <i class="fas fa-image fa-2x mb-2 d-block"></i> لا توجد صورة
                                </div>
                            @endif
                            <span class="position-absolute top-0 start-0 m-3 badge bg-primary px-3 py-2">
                                {{ $property->type }}
                            </span>
                        </div>

                        <!-- تفاصيل العقار -->
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark text-truncate">{{ $property->title }}</h5>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $property->city }}
                            </p>
                            <h4 class="fw-bold text-success mb-3">
                                {{ number_format($property->price) }} <small class="fs-6 text-muted">ر.س</small>
                            </h4>
                            <hr class="text-muted my-3">
                            <div class="d-grid">
                                <a href="{{ route('properties.show', $property->id) }}" class="btn btn-outline-primary">
                                    عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- أزرار التنقل بين الصفحات (Pagination) -->
        <div class="d-flex justify-content-center mt-5">
            {{ $properties->withQueryString()->links() }}
        </div>
    @else
        <!-- في حال لم يتم العثور على عقارات مطابقة -->
        <div class="text-center py-5 my-5">
            <i class="fas fa-search-minus fa-4x text-muted mb-3"></i>
            <h4 class="fw-bold">لم نجد أي نتائج!</h4>
            <p class="text-muted">جرب البحث بكلمات أخرى أو تغيير خيارات التصفية.</p>
            <a href="{{ url('/') }}" class="btn btn-primary mt-3">العودة للرئيسية</a>
        </div>
    @endif
</div>
@endsection