@extends('layout.dashboard')

@section('title', 'إضافة عقد جديد')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <h1 class="m-0 text-dark fw-bold">
                    إضافة عقد جديد
                </h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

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

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form action="{{ route('admin.contracts.store') }}"
                      method="POST">

                    @csrf
                    <input type="hidden"
       name="inquiry_id"
       value="{{ old('inquiry_id', request('inquiry_id')) }}">

                    <div class="row">

                        {{-- اختيار العقار --}}
                        <div class="col-md-6 mb-3">

                            <label for="property_id"
                                   class="form-label fw-bold">
                                العقار
                            </label>

                            <select name="property_id"
                                    id="property_id"
                                    class="form-select @error('property_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    اختر العقار...
                                </option>

                                @foreach($properties as $property)
                                    <option
                                        value="{{ $property->id }}"
                                        data-purpose="{{ $property->purpose }}"
                                        @selected(
                                            (string) old(
                                                'property_id',
                                                request('property_id')
                                            ) === (string) $property->id
                                        )
                                    >
                                        #{{ $property->id }}
                                        - {{ $property->type }}
                                        - {{ $property->address }}
                                        - {{ $property->purpose === 'rent'
                                            ? 'للإيجار'
                                            : 'للبيع' }}
                                    </option>
                                @endforeach

                            </select>

                            @error('property_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- نوع العقد --}}
                        <div class="col-md-6 mb-3">

                            <label for="contract_type_display"
                                   class="form-label fw-bold">
                                نوع العقد
                            </label>

                            <input type="text"
                                   id="contract_type_display"
                                   class="form-control"
                                   placeholder="يتم تحديده تلقائياً من العقار"
                                   readonly>

                        </div>

                        {{-- اختيار العميل --}}
                        <div class="col-md-6 mb-3">

                            <label for="user_id"
                                   class="form-label fw-bold">
                                العميل / المستأجر
                            </label>

                            <select name="user_id"
                                    id="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    اختر العميل...
                                </option>

                                @foreach($users as $user)
                                    <option
                                        value="{{ $user->id }}"
                                        @selected(
                                            (string) old(
                                                'user_id',
                                                request('user_id')
                                            ) === (string) $user->id
                                        )
                                    >
                                        {{ $user->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- تاريخ البدء --}}
                        <div class="col-md-6 mb-3">

                            <label for="start_date"
                                   class="form-label fw-bold">
                                تاريخ البدء
                            </label>

                            <input type="date"
                                   name="start_date"
                                   id="start_date"
                                   value="{{ old('start_date') }}"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   required>

                            @error('start_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- تاريخ الانتهاء: يظهر للإيجار فقط --}}
                        <div class="col-md-6 mb-3"
                             id="end_date_container">

                            <label for="end_date"
                                   class="form-label fw-bold">
                                تاريخ الانتهاء
                            </label>

                            <input type="date"
                                   name="end_date"
                                   id="end_date"
                                   value="{{ old('end_date') }}"
                                   class="form-control @error('end_date') is-invalid @enderror">

                            @error('end_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- تفاصيل العقد --}}
                        <div class="col-12 mb-3">

                            <label for="rental_details"
                                   id="contract_details_label"
                                   class="form-label fw-bold">
                                تفاصيل العقد
                            </label>

                            <textarea name="rental_details"
                                      id="rental_details"
                                      class="form-control @error('rental_details') is-invalid @enderror"
                                      rows="4"
                                      placeholder="أدخل تفاصيل العقد...">{{ old('rental_details') }}</textarea>

                            @error('rental_details')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- الشروط المالية --}}
                        <div class="col-12 mb-3">

                            <label for="financial_terms"
                                   class="form-label fw-bold">
                                الشروط المالية
                            </label>

                            <textarea name="financial_terms"
                                      id="financial_terms"
                                      class="form-control @error('financial_terms') is-invalid @enderror"
                                      rows="4"
                                      placeholder="أدخل المبلغ وطريقة الدفع والدفعات...">{{ old('financial_terms') }}</textarea>

                            @error('financial_terms')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- الأزرار --}}
                    <div class="d-flex justify-content-end gap-2 mt-3">

                        <a href="{{ route('admin.contracts.index') }}"
                           class="btn btn-secondary px-4">
                            إلغاء
                        </a>

                        <button type="submit"
                                class="btn btn-success px-4 fw-bold">

                            <i class="fas fa-save me-1"></i>
                            حفظ العقد
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const propertySelect = document.getElementById('property_id');
        const contractTypeDisplay =
            document.getElementById('contract_type_display');

        const detailsLabel =
            document.getElementById('contract_details_label');

        const detailsTextarea =
            document.getElementById('rental_details');

        const endDateContainer =
            document.getElementById('end_date_container');

        const endDateInput =
            document.getElementById('end_date');

        function updateContractFields() {
            const selectedOption =
                propertySelect.options[propertySelect.selectedIndex];

            const purpose =
                selectedOption?.dataset?.purpose ?? '';

            if (purpose === 'rent') {
                contractTypeDisplay.value = 'عقد إيجار';

                detailsLabel.textContent = 'تفاصيل الإيجار';

                detailsTextarea.placeholder =
                    'أدخل مدة الإيجار وشروط الإيجار...';

                endDateContainer.style.display = '';
                endDateInput.required = true;

            } else if (purpose === 'sale') {
                contractTypeDisplay.value = 'عقد بيع';

                detailsLabel.textContent = 'تفاصيل البيع';

                detailsTextarea.placeholder =
                    'أدخل تفاصيل وشروط بيع العقار...';

                endDateContainer.style.display = 'none';
                endDateInput.required = false;
                endDateInput.value = '';

            } else {
                contractTypeDisplay.value = '';

                detailsLabel.textContent = 'تفاصيل العقد';

                detailsTextarea.placeholder =
                    'أدخل تفاصيل العقد...';

                endDateContainer.style.display = '';
                endDateInput.required = false;
            }
        }

        propertySelect.addEventListener(
            'change',
            updateContractFields
        );

        updateContractFields();
    });
</script>

@endsection