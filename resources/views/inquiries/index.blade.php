@extends('layout.dashboard')

@section('title', 'طلبات المهتمين')

@section('content')

@php
    $statusLabels = [
        'new'       => 'جديد',
        'viewed'    => 'تمت المشاهدة',
        'accepted'  => 'مقبول',
        'rejected'  => 'مرفوض',
        'converted' => 'تحول إلى عقد',
    ];

    $statusClasses = [
        'new'       => 'bg-primary',
        'viewed'    => 'bg-secondary',
        'accepted'  => 'bg-success',
        'rejected'  => 'bg-danger',
        'converted' => 'bg-dark',
    ];
@endphp

<div class="container-fluid">

    {{-- عنوان الصفحة --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 fw-bold">
            طلبات المهتمين
        </h1>
    </div>

    {{-- رسالة النجاح --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">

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
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="إغلاق">
            </button>
        </div>
    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body table-responsive">

            <table class="table table-hover text-center align-middle mb-0">

                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>العقار</th>
                        <th>مقدم الطلب</th>
                        <th>رقم الهاتف</th>
                        <th>الرسالة</th>
                        <th>الحالة</th>
                        <th>تاريخ الطلب</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($inquiries as $inquiry)

                        <tr>

                            {{-- رقم الطلب --}}
                            <td>
                                {{ $inquiry->id }}
                            </td>

                            {{-- العقار --}}
                            <td>
                                @if($inquiry->property)

                                    <a href="{{ route('properties.show', $inquiry->property) }}"
                                       class="text-decoration-none fw-bold">

                                        {{ $inquiry->property->address ?? 'غير محدد' }}
                                    </a>

                                    <div class="small text-muted mt-1">
                                        {{ $inquiry->property->purpose === 'rent'
                                            ? 'للإيجار'
                                            : 'للبيع' }}
                                    </div>

                                @else

                                    <span class="text-muted">
                                        العقار غير موجود
                                    </span>

                                @endif
                            </td>

                            {{-- مقدم الطلب --}}
                            <td>
                                {{ $inquiry->sender->name ?? 'غير محدد' }}
                            </td>

                            {{-- رقم الهاتف --}}
                            <td dir="ltr">
                                {{ $inquiry->phone ?? 'غير متوفر' }}
                            </td>

                            {{-- الرسالة --}}
                            <td style="max-width: 250px; white-space: normal;">

                                {{ \Illuminate\Support\Str::limit(
                                    $inquiry->message ?: 'لا توجد رسالة',
                                    60
                                ) }}

                            </td>

                            {{-- الحالة --}}
                            <td>
                                <span class="badge {{ $statusClasses[$inquiry->status] ?? 'bg-secondary' }}">

                                    {{ $statusLabels[$inquiry->status]
                                        ?? $inquiry->status
                                        ?? 'غير محدد' }}

                                </span>
                            </td>

                            {{-- تاريخ الطلب --}}
                            <td>
                                {{ $inquiry->created_at?->format('Y-m-d') }}
                            </td>

                            {{-- الإجراءات --}}
                            <td>

                                <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">

                                    {{-- طلب جديد أو تمت مشاهدته --}}
                                    @if(in_array($inquiry->status, ['new', 'viewed'], true))

                                        {{-- قبول الطلب --}}
                                        <form action="{{ route('inquiries.accept', $inquiry) }}"
                                              method="POST"
                                              class="m-0">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('هل أنت متأكد من قبول هذا الطلب؟')">

                                                <i class="fa-solid fa-check"></i>
                                                قبول
                                            </button>

                                        </form>

                                        {{-- رفض الطلب --}}
                                        <form action="{{ route('inquiries.reject', $inquiry) }}"
                                              method="POST"
                                              class="m-0">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('هل أنت متأكد من رفض هذا الطلب؟')">

                                                <i class="fa-solid fa-xmark"></i>
                                                رفض
                                            </button>

                                        </form>

                                    {{-- الطلب مقبول --}}
                                    @elseif($inquiry->status === 'accepted')

                                        <span class="badge bg-success">
                                            تم قبول الطلب
                                        </span>

                                        {{-- تحويل الطلب إلى عقد --}}
                                        <a href="{{ route('admin.contracts.create', [
                                                'property_id' => $inquiry->property_id,
                                                'user_id'     => $inquiry->sender_id,
                                                'inquiry_id'  => $inquiry->id,
                                            ]) }}"
                                           class="btn btn-sm btn-primary">

                                            <i class="fa-solid fa-file-contract"></i>
                                            تحويل إلى عقد
                                        </a>

                                        {{-- إلغاء القبول ورفض الطلب --}}
                                        <form action="{{ route('inquiries.reject', $inquiry) }}"
                                              method="POST"
                                              class="m-0">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('هل تريد إلغاء القبول ورفض الطلب؟')">

                                                <i class="fa-solid fa-xmark"></i>
                                                رفض
                                            </button>

                                        </form>

                                    {{-- الطلب مرفوض --}}
                                    @elseif($inquiry->status === 'rejected')

                                        <span class="badge bg-danger">
                                            تم رفض الطلب
                                        </span>

                                    {{-- تم تحويل الطلب إلى عقد --}}
                                    @elseif($inquiry->status === 'converted')

                                        <span class="badge bg-dark">
                                            <i class="fa-solid fa-file-contract"></i>
                                            تم تحويله إلى عقد
                                        </span>

                                    {{-- حالة غير معروفة --}}
                                    @else

                                        <span class="text-muted">
                                            لا توجد إجراءات
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="py-5 text-muted">

                                <i class="fa-solid fa-envelope-open fa-2x mb-3"></i>

                                <div>
                                    لا توجد طلبات مهتمين حتى الآن.
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{-- ترقيم الصفحات --}}
            @if($inquiries->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $inquiries->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection