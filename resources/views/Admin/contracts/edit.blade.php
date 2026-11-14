@extends('layout.dashboard')

@section('title', 'تعديل العقد')

@section('content')
<div class="container-fluid" dir="rtl">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">
            تعديل العقد رقم {{ $contract->id }}
        </h1>

        <a href="{{ route('admin.contracts.show', $contract) }}"
           class="btn btn-outline-secondary">
            رجوع
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.contracts.update', $contract) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- العقار --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            العقار
                        </label>

                        <select name="property_id"
                                class="form-control"
                                required>

                            <option value="">اختر العقار</option>

                            @foreach($properties as $property)
                                <option value="{{ $property->id }}"
                                    @selected(
                                        old('property_id', $contract->property_id)
                                        == $property->id
                                    )>
                                    {{ $property->address ?? 'العقار رقم ' . $property->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- العميل --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            العميل
                        </label>

                        <select name="user_id"
                                class="form-control"
                                required>

                            <option value="">اختر العميل</option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    @selected(
                                        old('user_id', $contract->user_id)
                                        == $user->id
                                    )>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- تاريخ البداية --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            تاريخ البداية
                        </label>

                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ old(
                                   'start_date',
                                   $contract->start_date
                                       ? \Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')
                                       : ''
                               ) }}"
                               required>
                    </div>

                    {{-- تاريخ الانتهاء --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            تاريخ الانتهاء
                        </label>

                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ old(
                                   'end_date',
                                   $contract->end_date
                                       ? \Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')
                                       : ''
                               ) }}"
                               required>
                    </div>

                    {{-- حالة العقد --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            حالة العقد
                        </label>

                        <select name="status" class="form-control">
                            <option value="draft"
                                @selected(old('status', $contract->status) === 'draft')>
                                مسودة
                            </option>

                            <option value="active"
                                @selected(old('status', $contract->status) === 'active')>
                                نشط
                            </option>

                            <option value="completed"
                                @selected(old('status', $contract->status) === 'completed')>
                                مكتمل
                            </option>

                            <option value="expired"
                                @selected(old('status', $contract->status) === 'expired')>
                                منتهي
                            </option>

                            <option value="cancelled"
                                @selected(old('status', $contract->status) === 'cancelled')>
                                ملغي
                            </option>
                        </select>
                    </div>

                    {{-- تفاصيل الإيجار --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">
                            تفاصيل الإيجار
                        </label>

                        <textarea name="rental_details"
                                  class="form-control"
                                  rows="4">{{ old('rental_details', $contract->rental_details) }}</textarea>
                    </div>

                    {{-- الشروط المالية --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">
                            الشروط المالية
                        </label>

                        <textarea name="financial_terms"
                                  class="form-control"
                                  rows="4">{{ old('financial_terms', $contract->financial_terms) }}</textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit"
                                class="btn btn-warning px-4">
                            حفظ التعديلات
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

</div>
@endsection