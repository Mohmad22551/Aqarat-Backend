@extends('layout.dashboard')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark fw-bold">إدارة العقود</h1>
                </div>

                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.contracts.create') }}" class="btn btn-primary font-weight-bold">
                        <i class="fas fa-plus mr-2"></i>
                        إضافة عقد جديد
                    </a>
                </div>
            </div>
        </div>
    </div>
     <div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form action="{{ route('admin.contracts.index') }}"
              method="GET"
              class="row align-items-end">

            <div class="col-md-4">
                <label class="form-label font-weight-bold">
                    حالة العقد
                </label>

                <select name="status" class="form-control">
                    <option value="">جميع الحالات</option>

                    <option value="draft"
                        @selected(request('status') === 'draft')>
                        مسودة
                    </option>

                    <option value="active"
                        @selected(request('status') === 'active')>
                        نشط
                    </option>

                    <option value="completed"
                        @selected(request('status') === 'completed')>
                        مكتمل
                    </option>

                    <option value="expired"
                        @selected(request('status') === 'expired')>
                        منتهي
                    </option>

                    <option value="cancelled"
                        @selected(request('status') === 'cancelled')>
                        ملغي
                    </option>
                </select>
            </div>

            <div class="col-md-4 mt-3 mt-md-0">
                <button type="submit" class="btn btn-primary">
                    تطبيق الفلتر
                </button>

                <a href="{{ route('admin.contracts.index') }}"
                   class="btn btn-outline-secondary">
                    إعادة تعيين
                </a>
            </div>

        </form>
    </div>
</div>
    <section class="content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h3 class="card-title font-weight-bold text-primary">
                        <i class="fas fa-file-contract mr-2"></i>
                        قائمة العقود
                    </h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap text-center align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>العقار</th>
                                <th>العميل</th>
                                <th>حالة العقد</th>
                                <th>تاريخ البدء</th>
                                <th>تاريخ الانتهاء</th>
                                <th>التفاصيل والشروط</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($contracts ?? [] as $contract)
                                @php
                                    $status = $contract->status ?? 'active';

                                    $statusLabels = [
                                        'draft' => 'مسودة',
                                        'active' => 'نشط',
                                        'completed' => 'مكتمل',
                                        'expired' => 'منتهي',
                                        'cancelled' => 'ملغي',
                                    ];

                                    $statusClasses = [
                                        'draft' => 'bg-secondary',
                                        'active' => 'bg-success',
                                        'completed' => 'bg-primary',
                                        'expired' => 'bg-danger',
                                        'cancelled' => 'bg-dark',
                                    ];
                                @endphp

                                <tr>
                                    <td>{{ $contract->id }}</td>

                                    <td class="font-weight-bold">
                                        {{ $contract->property->address ?? 'غير محدد' }}
                                    </td>

                                    <td>
                                        {{ $contract->user->name ?? 'غير محدد' }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClasses[$status] ?? 'bg-secondary' }}">
                                            {{ $statusLabels[$status] ?? $status }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-success">
                                            {{ $contract->start_date?->format('Y-m-d') ?? 'غير محدد' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $contract->end_date?->format('Y-m-d') ?? 'غير محدد' }} </span>
                                    </td>

                                    <td class="text-muted" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                        {{ Str::limit($contract->rental_details ?: 'لا توجد تفاصيل', 30) }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.contracts.show', $contract) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye mr-1"></i>
                                            عرض
                                        </a>

                                        <a href="{{ route('admin.contracts.edit', $contract) }}"
                                            class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit mr-1"></i>
                                            تعديل
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        لا توجد عقود مضافة حتى الآن.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection