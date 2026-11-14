@extends('layout.dashboard')

@section('title', 'تفاصيل العقد')

@section('content')

@php
    $status = $contract->status ?? 'draft';

    $statusClasses = [
        'draft' => 'bg-secondary',
        'active' => 'bg-success',
        'expired' => 'bg-danger',
        'completed' => 'bg-primary',
        'cancelled' => 'bg-dark',
    ];

    $statusLabels = [
        'draft' => 'مسودة',
        'active' => 'نشط',
        'expired' => 'منتهي',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغي',
    ];

    $purpose = $contract->property?->purpose;

    $contractTypeLabel = match ($purpose) {
        'sale' => 'عقد بيع',
        'rent' => 'عقد إيجار',
        default => 'غير محدد',
    };

    $detailsTitle = match ($purpose) {
        'sale' => 'تفاصيل البيع',
        'rent' => 'تفاصيل الإيجار',
        default => 'تفاصيل العقد',
    };
@endphp

<div class="container-fluid" dir="rtl">

    {{-- رأس الصفحة --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="fw-bold mb-1">
                تفاصيل العقد
            </h1>

            <p class="text-muted mb-0">
                عرض معلومات العقد والعقار والعميل
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('admin.contracts.print', $contract) }}"
               target="_blank"
               class="btn btn-outline-dark">

                <i class="fas fa-print"></i>
                طباعة العقد
            </a>

            <a href="{{ route('admin.contracts.index') }}"
               class="btn btn-outline-secondary">

                <i class="fas fa-arrow-right"></i>
                رجوع
            </a>

            @if($contract->status === 'draft')
                <a href="{{ route('admin.contracts.edit', $contract) }}"
                   class="btn btn-warning">

                    <i class="fas fa-edit"></i>
                    تعديل العقد
                </a>
            @endif

        </div>

    </div>


    {{-- رسالة النجاح --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="إغلاق">
            </button>
        </div>
    @endif


    {{-- رسالة الخطأ --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="إغلاق">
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


    <div class="row g-4">

        {{-- بيانات العقد --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        بيانات العقد
                    </h5>
                </div>

                <div class="card-body">

                    <div class="row g-4">

                        {{-- رقم العقد --}}
                        <div class="col-md-6">

                            <label class="text-muted d-block mb-1">
                                رقم العقد
                            </label>

                            <strong>
                                {{ $contract->contract_number ?? '#' . $contract->id }}
                            </strong>

                        </div>


                        {{-- حالة العقد --}}
                        <div class="col-md-6">

                            <label class="text-muted d-block mb-1">
                                حالة العقد
                            </label>

                            <span class="badge {{ $statusClasses[$status] ?? 'bg-secondary' }}">
                                {{ $statusLabels[$status] ?? $status }}
                            </span>

                        </div>


                        {{-- نوع العقد --}}
                        <div class="col-md-6">

                            <label class="text-muted d-block mb-1">
                                نوع العقد
                            </label>

                            <strong>
                                {{ $contractTypeLabel }}
                            </strong>

                        </div>


                        {{-- تاريخ البداية --}}
                        <div class="col-md-6">

                            <label class="text-muted d-block mb-1">
                                تاريخ البداية
                            </label>

                            <strong>
                                {{ $contract->start_date?->format('Y-m-d') ?? 'غير محدد' }}
                            </strong>

                        </div>


                        {{-- تاريخ الانتهاء --}}
                        <div class="col-md-6">

                            <label class="text-muted d-block mb-1">
                                تاريخ الانتهاء
                            </label>

                            <strong>
                                @if($purpose === 'sale')
                                    لا يوجد لعقد البيع
                                @else
                                    {{ $contract->end_date?->format('Y-m-d') ?? 'غير محدد' }}
                                @endif
                            </strong>

                        </div>


                        {{-- قيمة العقار --}}
                        @if($contract->property)
                            <div class="col-md-6">

                                <label class="text-muted d-block mb-1">
                                    قيمة العقار
                                </label>

                                <strong class="text-success">
                                    {{ number_format($contract->property->price ?? 0) }}
                                    {{ $contract->property->currency ?? 'ل.س' }}
                                </strong>

                            </div>
                        @endif


                        <div class="col-12">
                            <hr>
                        </div>


                        {{-- تفاصيل العقد --}}
                        <div class="col-12">

                            <div class="mb-4">

                                <h6 class="fw-bold">
                                    {{ $detailsTitle }}
                                </h6>

                                <div class="bg-light rounded p-3"
                                     style="white-space: pre-line;">

                                    {{ $contract->rental_details
                                        ?: 'لا توجد تفاصيل مضافة.' }}
                                </div>

                            </div>


                            {{-- الشروط المالية --}}
                            <div>

                                <h6 class="fw-bold">
                                    الشروط المالية
                                </h6>

                                <div class="bg-light rounded p-3"
                                     style="white-space: pre-line;">

                                    {{ $contract->financial_terms
                                        ?: 'لا توجد شروط مالية مضافة.' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- العقار والعميل --}}
        <div class="col-lg-4">

            {{-- بيانات العقار --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        بيانات العقار
                    </h5>
                </div>

                <div class="card-body">

                    @if($contract->property)

                        <div class="mb-3">

                            <label class="text-muted d-block mb-1">
                                عنوان العقار
                            </label>

                            <strong>
                                {{ $contract->property->address
                                    ?? 'العقار رقم ' . $contract->property->id }}
                            </strong>

                        </div>


                        <div class="mb-3">

                            <label class="text-muted d-block mb-1">
                                نوع العقار
                            </label>

                            <strong>
                                {{ $contract->property->type ?? 'غير محدد' }}
                            </strong>

                        </div>


                        <div class="mb-3">

                            <label class="text-muted d-block mb-1">
                                غرض العقار
                            </label>

                            <span class="badge {{ $purpose === 'rent' ? 'bg-primary' : 'bg-success' }}">

                                {{ $purpose === 'rent'
                                    ? 'للإيجار'
                                    : ($purpose === 'sale' ? 'للبيع' : 'غير محدد') }}
                            </span>

                        </div>


                        <div class="mb-3">

                            <label class="text-muted d-block mb-1">
                                حالة العقار
                            </label>

                            <span class="badge bg-info text-dark">
                                {{ $contract->property->status ?? 'غير محدد' }}
                            </span>

                        </div>


                        <a href="{{ route('properties.show', $contract->property) }}"
                           class="btn btn-sm btn-outline-primary">

                            <i class="fas fa-eye"></i>
                            عرض العقار
                        </a>

                    @else

                        <div class="alert alert-warning mb-0">
                            بيانات العقار غير متوفرة.
                        </div>

                    @endif

                </div>

            </div>


            {{-- بيانات العميل --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        بيانات العميل
                    </h5>
                </div>

                <div class="card-body">

                    @if($contract->user)

                        <div class="mb-3">

                            <label class="text-muted d-block mb-1">
                                اسم العميل
                            </label>

                            <strong>
                                {{ $contract->user->name }}
                            </strong>

                        </div>


                        <div class="mb-3">

                            <label class="text-muted d-block mb-1">
                                البريد الإلكتروني
                            </label>

                            <span>
                                {{ $contract->user->email ?? 'غير متوفر' }}
                            </span>

                        </div>


                        @if(! empty($contract->user->phone))
                            <div>

                                <label class="text-muted d-block mb-1">
                                    رقم الهاتف
                                </label>

                                <span dir="ltr">
                                    {{ $contract->user->phone }}
                                </span>

                            </div>
                        @endif

                    @else

                        <div class="alert alert-warning mb-0">
                            بيانات العميل غير متوفرة.
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- إجراءات العقد --}}
    @if(
        auth()->check() &&
        auth()->user()->role === 'admin'
    )
        <div class="card border-0 shadow-sm mt-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    إجراءات العقد
                </h5>
            </div>

            <div class="card-body d-flex flex-wrap gap-2">

                {{-- تعديل العقد --}}
                @if($contract->status === 'draft')

                    <a href="{{ route('admin.contracts.edit', $contract) }}"
                       class="btn btn-warning">

                        <i class="fas fa-edit"></i>
                        تعديل العقد
                    </a>

                @endif


                {{-- اعتماد العقد --}}
                @if($contract->status === 'draft')

                    <form action="{{ route('admin.contracts.approve', $contract) }}"
                          method="POST"
                          class="d-inline m-0"
                          onsubmit="return confirm('هل تريد اعتماد هذا العقد وتفعيله؟')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-success">

                            <i class="fas fa-check-circle"></i>
                            اعتماد العقد
                        </button>

                    </form>

                @endif


                {{-- إلغاء العقد --}}
                @if(in_array($contract->status, ['draft', 'active'], true))

                    <form action="{{ route('admin.contracts.cancel', $contract) }}"
                          method="POST"
                          class="d-inline m-0"
                          onsubmit="return confirm('هل أنت متأكد من إلغاء العقد؟')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-danger">

                            <i class="fas fa-times-circle"></i>
                            إلغاء العقد
                        </button>

                    </form>

                @endif


                {{-- رسالة عند انتهاء الإجراءات --}}
                @if(in_array(
                    $contract->status,
                    ['cancelled', 'completed', 'expired'],
                    true
                ))

                    <span class="alert alert-secondary mb-0 py-2">
                        لا توجد إجراءات متاحة لهذا العقد.
                    </span>

                @endif

            </div>

        </div>
    @endif

</div>

@endsection