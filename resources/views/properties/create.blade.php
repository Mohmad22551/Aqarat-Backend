@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header text-white text-center py-3">
                <h3 class="mb-0"><i class="fas fa-home me-2"></i>إضافة عقار جديد</h3>
            </div>
            <div class="card-body p-4 p-md-5">
                
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="type" class="form-label required">
                                    <i class="fas fa-building me-2"></i>نوع العقار
                                </label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="">اختر النوع</option>
                                    <option value="شقة" {{ old('type') == 'شقة' ? 'selected' : '' }}>شقة</option>
                                    <option value="فيلا" {{ old('type') == 'فيلا' ? 'selected' : '' }}>فيلا</option>
                                    <option value="أرض" {{ old('type') == 'أرض' ? 'selected' : '' }}>أرض</option>
                                    <option value="مكتب" {{ old('type') == 'مكتب' ? 'selected' : '' }}>مكتب</option>
                                    <option value="محل" {{ old('type') == 'محل' ? 'selected' : '' }}>محل</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
    <label for="purpose" class="form-label fw-bold">
        غرض العقار
    </label>

    <select name="purpose"
            id="purpose"
            class="form-control @error('purpose') is-invalid @enderror"
            required>

        <option value="">اختر غرض العقار</option>

        <option value="sale"
            @selected(old('purpose') === 'sale')>
            للبيع
        </option>

        <option value="rent"
            @selected(old('purpose') === 'rent')>
            للإيجار
        </option>
    </select>

    @error('purpose')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
<div
    class="col-md-6"
    id="rent-period-wrapper"
    style="display: none;"
>
    <div class="form-group mb-3">
        <label
            for="rent_period"
            class="form-label fw-bold"
        >
            دورية الإيجار
        </label>

        <select
            name="rent_period"
            id="rent_period"
            class="form-select @error('rent_period') is-invalid @enderror"
        >
            <option value="">
                اختر دورية الإيجار
            </option>

            <option
                value="monthly"
                @selected(old('rent_period') === 'monthly')
            >
                شهري
            </option>

            <option
                value="yearly"
                @selected(old('rent_period') === 'yearly')
            >
                سنوي
            </option>
        </select>

        @error('rent_period')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="address" class="form-label required">
                                    <i class="fas fa-map-marker-alt me-2"></i>العنوان
                                </label>
                                <input type="text" name="address" id="address" class="form-control" placeholder="ادخل عنوان العقار" value="{{ old('address') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="city" class="form-label required">
                                    <i class="fas fa-city me-2"></i>المدينة
                                </label>
                                <input type="text" name="city" id="city" class="form-control" placeholder="ادخل المدينة" value="{{ old('city') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="price" class="form-label required">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    <span id="price-label">السعر</span>
                                </label>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        name="price"
                                        id="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        placeholder="ادخل السعر"
                                        value="{{ old('price') }}"
                                        min="1"
                                        step="1"
                                        required
                                    >
                                    <span class="input-group-text">ل.س</span>
                                </div>

                                <div
                                    id="rent-price-help"
                                    class="form-text"
                                    style="display: none;"
                                >
                                    أدخل قيمة الإيجار حسب الدورية المختارة.
                                </div>

                                @error('price')
                                    <div class="text-danger mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="area" class="form-label required">
                                    <i class="fas fa-ruler-combined me-2"></i>المساحة
                                </label>
                                <div class="input-group">
                                    <input type="number" name="area" id="area" class="form-control" placeholder="ادخل المساحة" value="{{ old('area') }}" required>
                                    <span class="input-group-text">م²</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="rooms" class="form-label">
                                    <i class="fas fa-door-open me-2"></i>عدد الغرف
                                </label>
                                <input type="number" name="rooms" id="rooms" class="form-control" placeholder="ادخل عدد الغرف" value="{{ old('rooms') }}" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="bathrooms" class="form-label">
                                    <i class="fas fa-bath me-2"></i>عدد الحمامات
                                </label>
                                <input type="number" name="bathrooms" id="bathrooms" class="form-control" placeholder="ادخل عدد الحمامات" value="{{ old('bathrooms') }}" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="floors" class="form-label">
                                    <i class="fas fa-layer-group me-2"></i>عدد الأدوار
                                </label>
                                <input type="number" name="floors" id="floors" class="form-control" placeholder="ادخل عدد الأدوار" value="{{ old('floors') }}" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-2"></i>وصف العقار
                        </label>
                        <textarea name="description" id="description" class="form-control" rows="4" placeholder="ادخل وصفًا مفصلاً للعقار (موقع العقار، المواصفات، الخ...)">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label for="images" class="form-label">
                            <i class="fas fa-images me-2"></i>صور العقار
                        </label>
                        <div class="input-group">
                            <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
                            <button class="btn btn-outline-secondary" type="button" id="inputGroupFileAddon04">
                                <i class="fas fa-upload"></i> اختر صور
                            </button>
                        </div>
                        <div class="form-text mt-2">يمكنك رفع عدة صور في وقت واحد (الصور المسموحة: JPG, PNG, JPEG, GIF)</div>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-5">
                        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-2"></i>إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>حفظ العقار
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const purpose = document.getElementById('purpose');
    const rentPeriodWrapper = document.getElementById('rent-period-wrapper');
    const rentPeriod = document.getElementById('rent_period');
    const priceLabel = document.getElementById('price-label');
    const rentPriceHelp = document.getElementById('rent-price-help');

    function updatePriceFields() {
        if (purpose.value === 'rent') {
            rentPeriodWrapper.style.display = 'block';
            rentPeriod.required = true;

            priceLabel.textContent = 'قيمة الإيجار';
            rentPriceHelp.style.display = 'block';

            return;
        }

        rentPeriodWrapper.style.display = 'none';
        rentPeriod.required = false;
        rentPeriod.value = '';

        priceLabel.textContent =
            purpose.value === 'sale'
                ? 'سعر البيع'
                : 'السعر';

        rentPriceHelp.style.display = 'none';
    }

    purpose.addEventListener('change', updatePriceFields);

    updatePriceFields();
});
</script>

@endsection