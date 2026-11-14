@extends('layout.dashboard') {{-- تأكد أن هذا هو اسم القالب الرئيسي لديك --}}

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark fw-bold">لوحة التحكم</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- صف البطاقات الإحصائية (Info Boxes) -->
            <div class="row">
                <!-- إجمالي العقارات -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-home"></i></span>
                        <div class="info-box-content text-right">
                            <span class="info-box-text font-weight-bold">إجمالي العقارات</span>
                            <span class="info-box-number fs-4">
                                {{ $totalProperties ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- العقارات المتاحة -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content text-right">
                            <span class="info-box-text font-weight-bold">العقارات المتاحة</span>
                            <span class="info-box-number fs-4">
                                {{ $availableProperties ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- العقارات المباعة/المؤجرة -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times-circle"></i></span>
                        <div class="info-box-content text-right">
                            <span class="info-box-text font-weight-bold">العقارات المباعة</span>
                            <span class="info-box-number fs-4">
                                {{ $soldProperties ?? 0 }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- نهاية صف البطاقات -->

            <!-- صف جدول أحدث العقارات -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h3 class="card-title font-weight-bold text-primary"><i class="fas fa-list me-2"></i> أحدث
                                العقارات المضافة</h3>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap text-center align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>الصورة</th>
                                        <th>العنوان</th>
                                        <th>النوع</th>
                                        <th>المدينة</th>
                                        <th>السعر</th>
                                        <th>الغرض</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($latestProperties ?? [] as $property)

                                        @php
                                            $purpose = trim((string) $property->purpose);
                                            $status = trim((string) $property->status);

                                            // غرض العقار
                                            $purposeLabel = match ($purpose) {
                                                'sale' => 'للبيع',
                                                'rent' => 'للإيجار',
                                                default => 'غير محدد',
                                            };

                                            $purposeClass = match ($purpose) {
                                                'sale' => 'bg-success',
                                                'rent' => 'bg-primary',
                                                default => 'bg-secondary',
                                            };

                                            // حالة العقار
                                            if (in_array($status, ['متاح', 'available', 'متاح للبيع', 'متاح للإيجار'], true)) {
                                                $statusLabel = $purpose === 'rent'
                                                    ? 'متاح للإيجار'
                                                    : 'متاح للبيع';

                                                $statusClass = 'bg-warning text-dark';
                                            } elseif (in_array($status, ['مباع', 'sold'], true)) {
                                                $statusLabel = 'مباع';
                                                $statusClass = 'bg-danger';
                                            } elseif (in_array($status, ['مؤجر', 'rented'], true)) {
                                                $statusLabel = 'مؤجر';
                                                $statusClass = 'bg-secondary';
                                            } else {
                                                $statusLabel = $status ?: 'غير محدد';
                                                $statusClass = 'bg-secondary';
                                            }
                                        @endphp

                                        <tr>
                                            <td>{{ $property->id }}</td>

                                            <td>
                                                @if($property->images && $property->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $property->images->first()->image_path) }}"
                                                        alt="صورة العقار" class="rounded"
                                                        style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <span class="badge bg-secondary">
                                                        لا توجد صورة
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="font-weight-bold">
                                                {{ Str::limit($property->address, 30) }}
                                            </td>

                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $property->type }}
                                                </span>
                                            </td>

                                            <td>{{ $property->city }}</td>

                                            <td class="text-success font-weight-bold">
                                                {{ number_format($property->price) }}
                                                {{ $property->currency ?? 'ل.س' }}
                                            </td>

                                            {{-- الغرض --}}
                                            <td>
                                                <span class="badge {{ $purposeClass }}">
                                                    {{ $purposeLabel }}
                                                </span>
                                            </td>

                                            {{-- الحالة --}}
                                            <td>
                                                <span class="badge {{ $statusClass }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>

                                            <td>
                                                <a href="{{ route('properties.show', $property) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                    عرض
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">
                                                لا توجد عقارات مضافة حتى الآن.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="card-footer text-center bg-white border-top">
                                <a href="{{ route('properties.index') }}" class="btn btn-outline-primary fw-bold px-4">
                                    عرض جميع العقارات <i class="fas fa-arrow-left mr-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- نهاية صف الجدول -->
        </div>
    </section>
@endsection