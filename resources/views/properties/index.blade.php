@extends('layout.dashboard')

@section('title', 'إدارة العقارات')

@section('content')

    <div class="container-fluid">

        {{-- عنوان الصفحة --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1 class="h3 mb-0 text-gray-800 fw-bold">

                @if(auth()->check() && auth()->user()->role === 'owner')
                    عقاراتي
                @elseif(auth()->check() && auth()->user()->role === 'user')
                    تصفح العقارات
                @else
                    إدارة العقارات
                @endif

            </h1>

            @if(
                    auth()->check() &&
                    in_array(auth()->user()->role, ['admin', 'owner'], true)
                )
                <a href="{{ route('properties.create') }}" class="btn btn-primary">

                    <i class="fas fa-plus"></i>
                    إضافة عقار جديد
                </a>
            @endif

        </div>


        {{-- رسالة النجاح --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق">
                </button>
            </div>
        @endif


        {{-- رسالة الخطأ --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق">
                </button>
            </div>
        @endif


        {{-- بطاقات العقارات --}}
        <div class="row">

            @forelse($properties as $property)

                @php
                    $approvalStatus = $property->approval_status ?? 'approved';

                    $approvalLabels = [
                        'pending' => 'قيد المراجعة',
                        'approved' => 'تمت الموافقة',
                        'rejected' => 'مرفوض',
                    ];

                    $approvalClasses = [
                        'pending' => 'bg-warning text-dark',
                        'approved' => 'bg-success',
                        'rejected' => 'bg-danger',
                    ];

                    $purposeLabel = match ($property->purpose) {
                        'sale' => 'للبيع',
                        'rent' => 'للإيجار',
                        default => 'غير محدد',
                    };
                @endphp

                <div class="col-xl-3 col-md-6 mb-4">

                    <div class="card border-left-primary shadow h-100 py-2">

                        <div class="card-body">

                            {{-- بيانات العقار --}}
                            <div class="row no-gutters align-items-center">

                                <div class="col mr-2">

                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <div class="text-xs fw-bold text-primary text-uppercase">
                                            {{ $property->type }}
                                        </div>

                                        <span class="badge {{ $property->purpose === 'rent'
                ? 'bg-primary'
                : 'bg-success' }}">

                                            {{ $purposeLabel }}
                                        </span>

                                    </div>


                                    <div class="h5 mb-0 fw-bold text-gray-800">
                                        {{ number_format($property->price) }} ل.س
                                    </div>


                                    <div class="text-xs text-gray-600 mt-2">

                                        <i class="fas fa-map-marker-alt"></i>

                                        {{ $property->address }}
                                    </div>


                                    <div class="text-xs text-gray-600 mt-1">

                                        <i class="fas fa-bed"></i>
                                        {{ $property->rooms ?? 0 }} غرف

                                        <span class="mx-1">|</span>

                                        <i class="fas fa-bath"></i>
                                        {{ $property->bathrooms ?? 0 }} حمام
                                    </div>

                                </div>

                            </div>


                            {{-- مراجعة العقار --}}
                            @if(
                                    auth()->check() &&
                                    in_array(auth()->user()->role, ['admin', 'owner'], true)
                                )
                                <div class="mt-3">

                                    {{-- قيد المراجعة --}}
                                    @if($approvalStatus === 'pending')

                                        <div class="text-center mb-2">
                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                <i class="fas fa-clock"></i>
                                                قيد المراجعة
                                            </span>
                                        </div>

                                        @if(auth()->user()->role === 'admin')
                                            <div class="d-flex justify-content-center gap-2">

                                                <form action="{{ route('properties.approve', $property) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-sm btn-success"
                                                        onclick="return confirm('هل تريد الموافقة على نشر العقار؟')">
                                                        <i class="fas fa-check"></i>
                                                        موافقة
                                                    </button>
                                                </form>

                                                <form action="{{ route('properties.reject', $property) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('هل تريد رفض العقار؟')">
                                                        <i class="fas fa-times"></i>
                                                        رفض
                                                    </button>
                                                </form>

                                            </div>
                                        @endif

                                        {{-- تمت الموافقة --}}
                                    @elseif($approvalStatus === 'approved')

                                        <div class="text-center">
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-check-circle"></i>
                                                تمت الموافقة
                                            </span>
                                        </div>

                                        {{-- مرفوض --}}
                                    @elseif($approvalStatus === 'rejected')

                                        <div class="text-center mb-2">
                                            <span class="badge bg-danger px-3 py-2">
                                                <i class="fas fa-ban"></i>
                                                مرفوض
                                            </span>
                                        </div>

                                        @if(auth()->user()->role === 'admin')
                                            <div class="text-center">
                                                <form action="{{ route('properties.approve', $property) }}" method="POST"
                                                    class="d-inline m-0">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                                        onclick="return confirm('هل تريد الموافقة على العقار؟')">
                                                        <i class="fas fa-check"></i>
                                                        إعادة الموافقة
                                                    </button>
                                                </form>
                                            </div>
                                        @endif

                                    @endif
                                </div>
                            @endif


                            {{-- أزرار العقار --}}
                            <div class="mt-3 d-flex flex-wrap gap-1">

                                {{-- عرض --}}
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-info">

                                    <i class="fas fa-eye"></i>
                                    عرض
                                </a>


                                {{-- تعديل وحذف: للأدمن أو مالك العقار --}}
                                @if(
                                        auth()->check() &&
                                        (
                                            auth()->user()->role === 'admin' ||
                                            (int) auth()->id() === (int) $property->user_id
                                        )
                                    )

                                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-warning">

                                        <i class="fas fa-edit"></i>
                                        تعديل
                                    </a>


                                    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="d-inline m-0">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('هل أنت متأكد من حذف العقار؟')">

                                            <i class="fas fa-trash"></i>
                                            حذف
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="card shadow mb-4">

                        <div class="card-body text-center py-5">

                            <i class="fas fa-home fa-3x text-gray-300 mb-3"></i>

                            <h5 class="text-gray-600">
                                لا توجد عقارات حالياً
                            </h5>

                            @if(
                                    auth()->check() &&
                                    in_array(auth()->user()->role, ['admin', 'owner'], true)
                                )
                                <p class="text-gray-500 mb-4">
                                    ابدأ بإضافة أول عقار الآن.
                                </p>

                                <a href="{{ route('properties.create') }}" class="btn btn-primary">

                                    <i class="fas fa-plus"></i>
                                    إضافة عقار جديد
                                </a>
                            @endif

                        </div>

                    </div>

                </div>

            @endforelse

        </div>


        {{-- ترقيم الصفحات --}}
        @if($properties->hasPages())
            <div class="d-flex justify-content-center">
                {{ $properties->links() }}
            </div>
        @endif

    </div>

@endsection