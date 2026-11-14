@extends('layout.dashboard')

@section('title', 'إدارة الفواتير')

@section('content')

@php
    $statusLabels = [
        'unpaid' => 'غير مدفوعة',
        'paid' => 'مدفوعة',
        'cancelled' => 'ملغاة',
    ];

    $statusClasses = [
        'unpaid' => 'bg-warning text-dark',
        'paid' => 'bg-success',
        'cancelled' => 'bg-danger',
    ];
@endphp

<div class="container-fluid" dir="rtl">

    {{-- رأس الصفحة --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <h1 class="h3 fw-bold mb-0">
            إدارة الفواتير
        </h1>

        <a href="{{ route('admin.invoices.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>
            إضافة فاتورة جديدة
        </a>

    </div>

    {{-- رسالة النجاح --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- رسالة الخطأ --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-body table-responsive">

            <table class="table table-hover text-center align-middle mb-0">

                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>العقد</th>
                        <th>العقار</th>
                        <th>العميل</th>
                        <th>المبلغ</th>
                        <th>تاريخ الدفع</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($invoices as $invoice)

                        <tr>

                            <td>
                                {{ $invoice->id }}
                            </td>

                            <td>
                                <a href="{{ route('admin.contracts.show', $invoice->contract_id) }}"
                                   class="text-decoration-none fw-bold">

                                    العقد #{{ $invoice->contract_id }}
                                </a>
                            </td>

                            <td>
                                {{ $invoice->contract?->property?->address
                                    ?? 'غير محدد' }}
                            </td>

                            <td>
                                {{ $invoice->contract?->user?->name
                                    ?? 'غير محدد' }}
                            </td>

                            <td class="fw-bold text-success">
                                {{ number_format($invoice->amount, 2) }}
                                ل.س
                            </td>

                            <td>
                                {{ $invoice->payment_date?->format('Y-m-d')
                                    ?? 'لم يتم الدفع' }}
                            </td>

                            <td>
                                <span class="badge {{ $statusClasses[$invoice->status] ?? 'bg-secondary' }}">

                                    {{ $statusLabels[$invoice->status]
                                        ?? $invoice->status }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1 flex-wrap">

                                    {{-- عرض --}}
                                    <a href="{{ route('admin.invoices.show', $invoice) }}"
                                       class="btn btn-sm btn-info">

                                        <i class="fas fa-eye"></i>
                                        عرض
                                    </a>

                                    {{-- تعديل --}}
                                    @if($invoice->status !== 'cancelled')
                                        <a href="{{ route('admin.invoices.edit', $invoice) }}"
                                           class="btn btn-sm btn-warning">

                                            <i class="fas fa-edit"></i>
                                            تعديل
                                        </a>
                                    @endif

                                    {{-- تسجيل الدفع --}}
                                    @if($invoice->status === 'unpaid')
                                        <form action="{{ route('admin.invoices.pay', $invoice) }}"
                                              method="POST"
                                              class="m-0">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="payment_date"
                                                   value="{{ now()->format('Y-m-d') }}">

                                            <button type="submit"
                                                    class="btn btn-sm btn-success"
                                                    onclick="return confirm('هل تريد تسجيل الفاتورة كمدفوعة؟')">

                                                <i class="fas fa-check"></i>
                                                تسجيل الدفع
                                            </button>
                                        </form>
                                    @endif

                                    {{-- إلغاء --}}
                                    @if($invoice->status !== 'cancelled')
                                        <form action="{{ route('admin.invoices.cancel', $invoice) }}"
                                              method="POST"
                                              class="m-0">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('هل تريد إلغاء الفاتورة؟')">

                                                <i class="fas fa-ban"></i>
                                                إلغاء
                                            </button>
                                        </form>
                                    @endif

                                    {{-- حذف --}}
                                    <form action="{{ route('admin.invoices.destroy', $invoice) }}"
                                          method="POST"
                                          class="m-0">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('هل أنت متأكد من حذف الفاتورة نهائياً؟')">

                                            <i class="fas fa-trash"></i>
                                            حذف
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="py-5 text-muted">

                                <i class="fas fa-file-invoice fa-3x mb-3"></i>

                                <div>
                                    لا توجد فواتير حتى الآن.
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            @if($invoices->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $invoices->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection