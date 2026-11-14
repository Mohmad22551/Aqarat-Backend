@extends('layouts.app')

@section('content')
<div
    class="container py-4"
    dir="rtl"
>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                تقرير العقارات حسب المحافظة
            </h2>

            <p class="text-muted mb-0">
                إحصائيات العقارات موزعة حسب المحافظة.
            </p>
        </div>

        <a
            href="{{ route('dashboard') }}"
            class="btn btn-outline-secondary"
        >
            العودة للوحة التحكم
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('reports.governorates') }}"
                class="row g-3 align-items-end"
            >
                <div class="col-md-8">
                    <label class="form-label">
                        المحافظة
                    </label>

                    <select
                        name="governorate"
                        class="form-select"
                    >
                        <option value="">
                            كل المحافظات
                        </option>

                        @foreach ($governorates as $governorate)
                            <option
                                value="{{ $governorate }}"
                                @selected(
                                    $selectedGovernorate === $governorate
                                )
                            >
                                {{ $governorate }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        عرض التقرير
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($selectedGovernorate === '')
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">
                ملخص المحافظات
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th>المحافظة</th>
                            <th>عدد العقارات</th>
                            <th>للبيع</th>
                            <th>للإيجار</th>
                            <th>إجمالي القيمة</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($governorateStats as $stat)
                            <tr>
                                <td class="fw-bold">
                                    {{ $stat->city }}
                                </td>

                                <td>
                                    {{ $stat->total }}
                                </td>

                                <td>
                                    {{ $stat->sales_count }}
                                </td>

                                <td>
                                    {{ $stat->rentals_count }}
                                </td>

                                <td>
                                    {{ number_format($stat->total_value) }}
                                    ل.س
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="5"
                                    class="py-4 text-muted"
                                >
                                    لا توجد بيانات.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            @if ($selectedGovernorate)
                عقارات محافظة
                {{ $selectedGovernorate }}
            @else
                جميع العقارات
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>المحافظة</th>
                        <th>النوع</th>
                        <th>الغرض</th>
                        <th>الحالة</th>
                        <th>السعر</th>
                        <th>المالك</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($properties as $property)
                        <tr>
                            <td>
                                {{ $property->id }}
                            </td>

                            <td>
                                {{ $property->city }}
                            </td>

                            <td>
                                {{ $property->type }}
                            </td>

                            <td>
                                {{ $property->purpose === 'sale'
                                    ? 'بيع'
                                    : 'إيجار' }}
                            </td>

                            <td>
                                {{ $property->status }}
                            </td>

                            <td>
                                {{ number_format($property->price) }}
                                {{ $property->currency }}
                            </td>

                            <td>
                                {{ $property->user?->name ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="7"
                                class="py-4 text-muted"
                            >
                                لا توجد عقارات ضمن هذه المحافظة.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection