@extends('layout.dashboard')

@section('title', 'تفاصيل العقار')

@section('content')
<style>
    .property-card { border: none; border-radius: 15px; overflow: hidden; transition: 0.3s; }
    .info-label { color: #858796; font-size: 0.85rem; margin-bottom: 2px; }
    .info-value { color: #4e73df; font-weight: 700; font-size: 1.1rem; }
    .icon-box { 
        width: 45px; height: 45px; 
        background: rgba(78, 115, 223, 0.1); 
        color: #4e73df; 
        border-radius: 10px; 
        display: flex; align-items: center; justify-content: center; 
        margin-left: 15px;
    }
    .main-img-container { position: relative; border-radius: 20px; overflow: hidden; height: 450px; background: #f8f9fc; }
    .main-img-container img { width: 100%; height: 100%; object-fit: cover; }
    .thumb-img { height: 80px; object-fit: cover; border-radius: 10px; cursor: pointer; transition: 0.2s; border: 2px solid transparent; }
    .thumb-img:hover { transform: scale(1.05); }
    .active-thumb { border-color: #4e73df !important; opacity: 0.7; }
    .price-tag { font-size: 1.5rem; color: #1cc88a; font-weight: 800; }
</style>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <span class="text-primary">#{{ $property->id }}</span> | {{ $property->type }} في {{ $property->city }}
        </h1>
        <div>
            <a href="{{ route('properties.edit', $property->id) }}" class="btn btn-primary btn-icon-split shadow-sm">
                <span class="icon text-white-50"><i class="fas fa-edit"></i></span>
                <span class="text">تعديل البيانات</span>
            </a>
            <a href="{{ route('properties.index') }}" class="btn btn-light btn-icon-split shadow-sm border">
                <span class="icon text-gray-600"><i class="fas fa-arrow-right"></i></span>
                <span class="text">رجوع</span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-7 col-lg-6">
            <div class="card shadow mb-4 property-card">
                <div class="card-body p-2">
                    @php
                        $mainImage = $property->images->where('is_main', 1)->first() ?? $property->images->first();
                    @endphp
                    
                    @if($mainImage)
                        <div class="main-img-container">
                            <img src="{{ asset('storage/' . $mainImage->image_path) }}" id="mainPropertyImage" class="img-fluid">
                            <div class="position-absolute top-0 right-0 m-3">
                                <span class="badge {{ $property->status == 'متاح' ? 'bg-success' : 'bg-danger' }} p-2 px-3 shadow">
                                    {{ $property->status }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="row mt-3 px-2 overflow-auto flex-nowrap pb-2" style="scrollbar-width: thin;">
                            @foreach($property->images as $image)
                                <div class="col-3">
                                    <div class="position-relative">
                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                             class="thumb-img w-100 {{ $image->id == $mainImage->id ? 'active-thumb' : '' }}"
                                             onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}', this)">
                                        
                                        <div class="mt-1 d-flex justify-content-between">
                                            <form action="{{ route('properties.images.destroy', [$property->id, $image->id]) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-link text-danger p-0" onclick="return confirm('حذف؟')"><i class="fas fa-times-circle"></i></button>
                                            </form>
                                            @if(!$image->is_main)
                                            <form action="{{ route('properties.images.setMain', [$property->id, $image->id]) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-link text-warning p-0"><i class="far fa-star"></i></button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                  
                        <div class="text-center py-5 bg-light rounded" style="height: 400px; display: flex; flex-direction: column; justify-content: center;">
                            <i class="fas fa-image fa-4x text-gray-300 mb-3"></i>
                            <p class="text-gray-500">لا يوجد صور متاحة</p>
                            <a href="{{ route('properties.edit', $property->id) }}" class="btn btn-outline-primary btn-sm mx-auto">إضافة صور الآن</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-5 col-lg-6">
            <div class="card shadow mb-4 property-card border-bottom-primary">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">السعر المطلوب</div>
                            <div class="price-tag">{{ number_format($property->price) }} <small>ل.س</small></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4 property-card">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-gray-800">المواصفات الأساسية</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-4 d-flex align-items-center">
                            <div class="icon-box"><i class="fas fa-ruler-combined"></i></div>
                            <div>
                                <div class="info-label">المساحة</div>
                                <div class="info-value">{{ $property->area }} م²</div>
                            </div>
                        </div>
                        <div class="col-6 mb-4 d-flex align-items-center">
                            <div class="icon-box"><i class="fas fa-bed"></i></div>
                            <div>
                                <div class="info-label">عدد الغرف </div>
                                <div class="info-value">{{ $property->rooms ?? '0' }}</div>
                            </div>
                        </div>
                        <div class="col-6 mb-4 d-flex align-items-center">
                            <div class="icon-box"><i class="fas fa-bath"></i></div>
                            <div>
                                <div class="info-label">الحمامات</div>
                                <div class="info-value">{{ $property->bathrooms ?? '0' }}</div>
                            </div>
                        </div>
                        <div class="col-6 mb-4 d-flex align-items-center">
                            <div class="icon-box"><i class="fas fa-layer-group"></i></div>
                            <div>
                                <div class="info-label">الطوابق</div>
                                <div class="info-value">{{ $property->floors ?? '1' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <div class="d-flex mb-2">
                            <span class="text-gray-600 w-25">العنوان:</span>
                            <span class="font-weight-bold">{{ $property->address }}</span>
                        </div>
                        <div class="d-flex mb-2">
                            <span class="text-gray-600 w-25">المدينة:</span>
                            <span class="font-weight-bold">{{ $property->city }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($property->admin)
            <div class="card shadow mb-4 property-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-2 text-primary ml-3">
                            <i class="fas fa-user-tie fa-2x"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small">المسؤول عن العقار</div>
                            <div class="font-weight-bold">{{ $property->user?->name ??'غير معرف' }}</div>
                            <div class="small">{{ $property->user?->email }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($property->description)
    <div class="card shadow mb-4 property-card">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-info-circle ml-2"></i>وصف العقار</h6>
        </div>
        <div class="card-body">
            <p class="lead text-gray-700" style="line-height: 1.8;">
                {{ $property->description }}
            </p>
        </div>
    </div>
    @endif

</div>

<script>
    // هذه الدالة يجب أن تكون خارج أي مستمع أحداث لضمان وصول onclick إليها
    function changeMainImage(imageSrc, element) {
        const mainImage = document.getElementById('mainPropertyImage');
        
        if (mainImage) {
            // 1. تغيير المسار
            mainImage.src = imageSrc;
            
            // 2. تأثير الوميض البسيط للتأكيد على التغيير
            mainImage.style.opacity = '0.5';
            setTimeout(() => {
                mainImage.style.opacity = '1';
            }, 100);

            // 3. تحديث مظهر الصور المصغرة
            document.querySelectorAll('.thumb-img').forEach(img => {
                img.classList.remove('active-thumb');
                img.style.border = '2px solid transparent';
            });
            
            // 4. تمييز الصورة النشطة
            element.classList.add('active-thumb');
            element.style.border = '2px solid #4e73df';
        } else {
            console.error("عنصر الصورة mainPropertyImage غير موجود في الصفحة!");
        }
    }
</script>
@endsection