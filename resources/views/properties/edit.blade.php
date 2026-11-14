@extends('layout.dashboard')

@section('edit_title')
تعديل   
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">تعديل العقار</h1>
        <a href="{{ route('properties.show', $property->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
    <label for="purpose" class="form-label fw-bold">
        غرض العقار
    </label>

    <select name="purpose"
            id="purpose"
            class="form-control @error('purpose') is-invalid @enderror"
            required>

        <option value="sale"
            @selected(old('purpose', $property->purpose) === 'sale')>
            للبيع
        </option>

        <option value="rent"
            @selected(old('purpose', $property->purpose) === 'rent')>
            للإيجار
        </option>
    </select>

    @error('purpose')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

                <!-- المعلومات الأساسية -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>نوع العقار *</label>
                            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">اختر النوع</option>
                                <option value="apartment" {{ $property->type == 'apartment' ? 'selected' : '' }}>شقة</option>
                                <option value="villa" {{ $property->type == 'villa' ? 'selected' : '' }}>فيلا</option>
                                <option value="office" {{ $property->type == 'office' ? 'selected' : '' }}>مكتب</option>
                                <option value="shop" {{ $property->type == 'shop' ? 'selected' : '' }}>محل تجاري</option>
                                <option value="land" {{ $property->type == 'land' ? 'selected' : '' }}>أرض</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>الحالة *</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="available" {{ $property->status == 'available' ? 'selected' : '' }}>متاح</option>
                                <option value="sold" {{ $property->status == 'sold' ? 'selected' : '' }}>مباع</option>
                                <option value="rented" {{ $property->status == 'rented' ? 'selected' : '' }}>مؤجر</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>العنوان *</label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $property->address) }}" required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>المدينة *</label>
                            <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $property->city) }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- التفاصيل المالية -->
                <h5 class="mb-3 mt-4">التفاصيل المالية</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>السعر (ل.س) *</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $property->price) }}" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>المساحة (م²) *</label>
                            <input type="number" name="area" class="form-control @error('area') is-invalid @enderror" value="{{ old('area', $property->area) }}" required>
                            @error('area')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- المواصفات -->
                <h5 class="mb-3 mt-4">المواصفات (للشقق والفلل فقط)</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>عدد الغرف</label>
                            <input type="number" name="rooms" class="form-control @error('rooms') is-invalid @enderror" value="{{ old('rooms', $property->rooms) }}">
                            @error('rooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>عدد الحمامات</label>
                            <input type="number" name="bathrooms" class="form-control @error('bathrooms') is-invalid @enderror" value="{{ old('bathrooms', $property->bathrooms) }}">
                            @error('bathrooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>عدد الطوابق</label>
                            <input type="number" name="floors" class="form-control" value="{{ old('floors', $property->floors) }}">
                        </div>
                    </div>
                </div>

                <!-- الوصف -->
                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $property->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                   <div class="form-group">
                    <label>صور العقار</label>
                    <input type="file" name="images[]" class="form-control-file" multiple accept="image/*">
                    <small class="form-text text-muted">يمكنك اختيار عدة صور</small>
                </div>


                <!-- الأزرار -->
                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> حفظ التعديلات
                    </button>
                    <a href="{{ route('properties.show', $property->id) }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-times"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection