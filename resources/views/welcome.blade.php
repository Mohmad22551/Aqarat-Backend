@extends('layouts.app')

@section('content')
<div class="container my-3 text-end">
    @guest
        <a href="{{ route('login') }}" class="btn btn-outline-primary">دخول</a>
        <a href="{{ route('register') }}" class="btn btn-primary">تسجيل</a>
    @else
        <span class="text-muted">أهلاً، {{ Auth::user()->name }}</span>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-info">لوحة التحكم</a>
    @endguest
</div>
<div class="position-relative bg-dark text-white text-center d-flex align-items-center justify-content-center" style="min-height: 80vh; background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
    <div class="container px-4 z-index-1">
        
        <h1 class="display-3 fw-bolder mb-4 text-shadow">اكتشف بيت أحلامك اليوم</h1>
        <p class="lead mb-5 fs-4 text-light">آلاف العقارات الموثوقة للبيع والإيجار بانتظارك بنقرة واحدة.</p>

        <div class="bg-white p-2 p-md-4 rounded-4 shadow-lg mx-auto" style="max-width: 950px;">
            <form action="{{ route('properties.search') }}" method="GET">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-4">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-marker-alt text-primary"></i></span>
                            <input type="text" name="city" class="form-control border-start-0 bg-light" placeholder="أين تريد أن تسكن؟" value="{{ request('city') }}">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <select name="type" class="form-select form-select-lg bg-light">
                            <option value="">نوع العقار</option>
                            <option value="شقة">شقة</option>
                            <option value="فيلا">فيلا</option>
                            <option value="أرض">أرض</option>
                            <option value="مكتب">مكتب</option>
                            <option value="محل">محل</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <input type="number" name="max_price" class="form-control form-control-lg bg-light" placeholder="أقصى سعر (ل.س)">
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-3">
                            بحث <i class="fas fa-search ms-1"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="bg-light py-5 border-bottom">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="text-primary mb-3"><i class="fas fa-shield-alt fa-3x"></i></div>
                    <h4 class="fw-bold">عقارات موثوقة</h4>
                    <p class="text-muted mb-0">جميع العقارات المعروضة يتم التحقق منها ومن أصحابها لضمان أمانك.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="text-primary mb-3"><i class="fas fa-hand-holding-usd fa-3x"></i></div>
                    <h4 class="fw-bold">أفضل الأسعار</h4>
                    <p class="text-muted mb-0">نوفر لك خيارات تناسب جميع الميزانيات مع إمكانية التواصل المباشر مع المالك.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <div class="text-primary mb-3"><i class="fas fa-headset fa-3x"></i></div>
                    <h4 class="fw-bold">دعم فني مستمر</h4>
                    <p class="text-muted mb-0">فريقنا متواجد دائماً لمساعدتك في العثور على العقار المناسب لك.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5 my-4">
    <div class="d-flex justify-content-between align-items-end mb-5 border-bottom pb-3">
        <div>
            <h2 class="fw-bold mb-1">المضافة حديثاً</h2>
            <p class="text-muted mb-0">تصفح أحدث العقارات التي تم إدراجها في المنصة</p>
        </div>
        <a href="{{ route('properties.index') }}" class="btn btn-outline-dark px-4 rounded-pill">عرض الكل <i class="fas fa-arrow-left ms-2"></i></a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($latestProperties as $property)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="transition: transform 0.3s ease;">
                    
                    <div class="position-relative">
                        <span class="badge bg-{{ $property->status == 'للبيع' ? 'danger' : 'success' }} position-absolute top-0 start-0 m-3 p-2 px-3 fs-6 rounded-pill z-index-2 shadow-sm">
                            {{ $property->status }}
                        </span>
                        
                        @if($property->images->count() > 0)
                            <img src="{{ asset('storage/' . $property->images->first()->image_path) }}" class="card-img-top" alt="{{ $property->type }}" style="height: 250px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/600x400?text=لا+توجد+صورة" class="card-img-top" alt="لا توجد صورة" style="height: 250px; object-fit: cover;">
                        @endif
                        
                        <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                            <h4 class="text-white fw-bold mb-0">{{ number_format($property->price) }} <span class="fs-6 fw-normal">ل.س</span></h4>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $property->type }} في {{ $property->city }}</h5>
                        <p class="text-muted small mb-3"><i class="fas fa-map-marker-alt text-secondary me-1"></i> {{ Str::limit($property->address, 40) }}</p>
                        
                        <div class="d-flex justify-content-between text-secondary small border-top pt-3 mt-3">
                            <span title="المساحة"><i class="fas fa-vector-square text-primary me-1"></i> {{ $property->area }} م²</span>
                            @if($property->rooms)
                                <span title="عدد الغرف"><i class="fas fa-bed text-primary me-1"></i> {{ $property->rooms }}</span>
                            @endif
                            @if($property->bathrooms)
                                <span title="عدد الحمامات"><i class="fas fa-bath text-primary me-1"></i> {{ $property->bathrooms }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top-0 p-4 pt-0">
                        <a href="{{ route('properties.show', $property->id) }}" class="btn btn-light w-100 fw-bold text-primary border rounded-3 py-2">
                            التفاصيل <i class="fas fa-chevron-left ms-1 small"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-light rounded-4">
                    <i class="fas fa-home fa-4x text-secondary mb-3 opacity-50"></i>
                    <h4 class="fw-bold text-dark">لا توجد عقارات حالياً</h4>
                    <p class="text-muted">كن أول من يضيف عقاراً في منصتنا!</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.15)!important;
    }
</style>
@endsection