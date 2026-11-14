@extends('layout.dashboard')

@section('title', 'تفاصيل العقار')

@section('content')

@php
    $currentUser = auth()->user();

    // الأدمن يستطيع إدارة كل العقارات، والمالك يستطيع إدارة عقاره فقط
    $canManageProperty = $currentUser &&
        (
            $currentUser->role === 'admin' ||
            (
                $currentUser->role === 'owner' &&
                (int) $currentUser->id === (int) $property->user_id
            )
        );

    // التأكد أن المستخدم ليس مالك العقار
    $isOwner = $currentUser &&
        (int) $currentUser->id === (int) $property->user_id;

    // الحالات التي نعتبر فيها العقار متاحاً
    $isAvailable = in_array(
        trim((string) $property->status),
        [
            'متاح',
            'متاح للبيع',
            'متاح للإيجار',
            'available',
        ],
        true
    );

    // المستخدم العادي فقط يستطيع إرسال طلب
    $canSendInquiry = $currentUser &&
        $currentUser->role === 'user' &&
        ! $isOwner &&
        $isAvailable;

    $purposeLabel = match ($property->purpose) {
        'sale' => 'للبيع',
        'rent' => 'للإيجار',
        default => 'غير محدد',
    };

    $mainImage = $property->images?->firstWhere('is_main', 1)
        ?? $property->images?->first();
@endphp


<div class="container-fluid" dir="rtl">

    {{-- رسائل النجاح --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- رسائل الخطأ --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- أخطاء التحقق --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- رأس الصفحة --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="fw-bold mb-1">
                #{{ $property->id }} |
                {{ $property->type }}
                في {{ $property->city }}
            </h1>

            <p class="text-muted mb-0">
                {{ $property->address }}
            </p>
        </div>

        <div class="d-flex gap-2">

            {{-- يظهر فقط للأدمن أو مالك العقار --}}
            @if($canManageProperty)
                <a href="{{ route('properties.edit', $property) }}"
                   class="btn btn-primary">

                    <i class="fas fa-edit"></i>
                    تعديل البيانات
                </a>
            @endif

            <a href="{{ route('properties.index') }}"
               class="btn btn-outline-secondary">

                <i class="fas fa-arrow-right"></i>
                رجوع
            </a>

        </div>
    </div>


    <div class="row g-4">

        {{-- الصور --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm overflow-hidden">

                @if($mainImage)

                    <img id="mainPropertyImage"
                         src="{{ asset('storage/' . $mainImage->image_path) }}"
                         alt="{{ $property->type }}"
                         class="w-100"
                         style="height: 520px; object-fit: cover;">

                @else

                    <div class="d-flex flex-column justify-content-center align-items-center bg-light"
                         style="height: 480px;">

                        <i class="fas fa-image fa-5x text-muted mb-3"></i>

                        <h5 class="text-muted">
                            لا توجد صور متاحة
                        </h5>

                        @if($canManageProperty)
                            <a href="{{ route('properties.edit', $property) }}"
                               class="btn btn-outline-primary mt-2">

                                إضافة صور الآن
                            </a>
                        @endif

                    </div>

                @endif

            </div>


            {{-- الصور المصغرة --}}
            @if($property->images && $property->images->count() > 1)

                <div class="d-flex gap-2 flex-wrap mt-3">

                    @foreach($property->images as $image)

                        <button type="button"
                                class="border-0 bg-transparent p-0"
                                onclick="changeMainImage(
                                    '{{ asset('storage/' . $image->image_path) }}'
                                )">

                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 alt="صورة العقار"
                                 class="rounded border"
                                 style="
                                     width: 110px;
                                     height: 80px;
                                     object-fit: cover;
                                     cursor: pointer;
                                 ">

                        </button>

                    @endforeach

                </div>

            @endif

        </div>


        {{-- بيانات العقار --}}
        <div class="col-lg-5">

            {{-- السعر والغرض --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <div class="text-primary mb-2">
                                السعر المطلوب
                            </div>

                            <h3 class="fw-bold text-success mb-0">
                                {{ number_format($property->price) }}
                                {{ $property->currency ?? 'ل.س' }}
                            </h3>
                        </div>

                        <div class="text-center">
                            <i class="fas fa-tag fa-2x mb-2"></i>

                            <div>
                                <span class="badge bg-success">
                                    {{ $purposeLabel }}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>


            {{-- المواصفات --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">

                    <h5 class="fw-bold mb-0">
                        المواصفات الأساسية
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-light rounded p-3 text-primary">
                                    <i class="fas fa-ruler-combined"></i>
                                </div>

                                <div>
                                    <div class="text-muted small">
                                        المساحة
                                    </div>

                                    <strong>
                                        {{ $property->area ?? 0 }} م²
                                    </strong>
                                </div>

                            </div>
                        </div>


                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-light rounded p-3 text-primary">
                                    <i class="fas fa-bed"></i>
                                </div>

                                <div>
                                    <div class="text-muted small">
                                        عدد الغرف
                                    </div>

                                    <strong>
                                        {{ $property->rooms ?? 0 }}
                                    </strong>
                                </div>

                            </div>
                        </div>


                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-light rounded p-3 text-primary">
                                    <i class="fas fa-bath"></i>
                                </div>

                                <div>
                                    <div class="text-muted small">
                                        الحمامات
                                    </div>

                                    <strong>
                                        {{ $property->bathrooms ?? 0 }}
                                    </strong>
                                </div>

                            </div>
                        </div>


                        <div class="col-6">
                            <div class="d-flex align-items-center gap-3">

                                <div class="bg-light rounded p-3 text-primary">
                                    <i class="fas fa-layer-group"></i>
                                </div>

                                <div>
                                    <div class="text-muted small">
                                        الطوابق
                                    </div>

                                    <strong>
                                        {{ $property->floors ?? 0 }}
                                    </strong>
                                </div>

                            </div>
                        </div>

                    </div>


                    <hr class="my-4">


                    <div class="row mb-3">
                        <div class="col-4 text-muted">
                            العنوان:
                        </div>

                        <div class="col-8 fw-bold">
                            {{ $property->address }}
                        </div>
                    </div>


                    <div class="row mb-3">
                        <div class="col-4 text-muted">
                            المدينة:
                        </div>

                        <div class="col-8 fw-bold">
                            {{ $property->city }}
                        </div>
                    </div>


                    <div class="row mb-3">
                        <div class="col-4 text-muted">
                            نوع العقار:
                        </div>

                        <div class="col-8 fw-bold">
                            {{ $property->type }}
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-4 text-muted">
                            الغرض:
                        </div>

                        <div class="col-8">
                            <span class="badge bg-success">
                                {{ $purposeLabel }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>


    {{-- وصف العقار --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-info-circle"></i>
                وصف العقار
            </h5>
        </div>

        <div class="card-body">
            <p class="mb-0" style="white-space: pre-line;">
                {{ $property->description ?: 'لا يوجد وصف مضاف لهذا العقار.' }}
            </p>
        </div>

    </div>


    {{-- نموذج إرسال الطلب --}}
    @if($canSendInquiry)

        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">
                    <i class="fas fa-envelope text-primary"></i>

                    {{ $property->purpose === 'sale'
                        ? 'إرسال طلب شراء العقار'
                        : 'إرسال طلب استئجار العقار' }}
                </h5>

            </div>

            <div class="card-body">

                <form action="{{ route('inquiries.store', $property) }}"
                      method="POST">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label for="phone"
                                   class="form-label fw-bold">

                                رقم الهاتف
                            </label>

                            <input type="text"
                                   name="phone"
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="مثال: 09XXXXXXXX"
                                   required>

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-12 mb-3">

                            <label for="message"
                                   class="form-label fw-bold">

                                رسالة إلى مالك العقار
                            </label>

                            <textarea name="message"
                                      id="message"
                                      rows="5"
                                      class="form-control @error('message') is-invalid @enderror"
                                      placeholder="اكتب استفسارك أو الوقت المناسب للتواصل...">{{ old('message') }}</textarea>

                            @error('message')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="col-12">

                            <button type="submit"
                                    class="btn btn-primary px-4">

                                <i class="fas fa-paper-plane"></i>
                                إرسال الطلب
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


    {{-- المستخدم غير مسجل --}}
    @elseif(! $currentUser)

        <div class="alert alert-info mt-4">
            يجب تسجيل الدخول لإرسال طلب على هذا العقار.
        </div>


    {{-- العقار تابع للمستخدم --}}
    @elseif($isOwner)

        <div class="alert alert-secondary mt-4">
            هذا العقار تابع لك، لذلك لا يمكنك إرسال طلب عليه.
        </div>


    {{-- العقار غير متاح --}}
    @elseif(! $isAvailable)

        <div class="alert alert-warning mt-4">
            هذا العقار غير متاح حالياً، لذلك لا يمكن إرسال طلب عليه.
        </div>

    @endif

</div>


<script>
    function changeMainImage(imageUrl) {
        const mainImage = document.getElementById('mainPropertyImage');

        if (mainImage) {
            mainImage.src = imageUrl;
        }
    }
</script>

@endsection