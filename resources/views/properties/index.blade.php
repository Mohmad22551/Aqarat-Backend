@extends('layout.dashboard')

@section('title')
إدارة العقارات
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">إدارة العقارات</h1>
        <a href="{{ route('properties.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة عقار جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- Content Row -->
    <div class="row">
        @forelse($properties as $property)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                {{ $property->type }}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($property->price) }} ل.س
                            </div>
                            <div class="text-xs text-gray-600 mt-2">
                                <i class="fas fa-map-marker-alt"></i> {{ $property->address }}
                            </div>
                            <div class="text-xs text-gray-600 mt-1">
                                <i class="fas fa-bed"></i> {{ $property->rooms }} غرف | 
                                <i class="fas fa-bath"></i> {{ $property->bathrooms }} حمام
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('properties.show', $property->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>عرض
                        </a>
                        @if(auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->id === $property->user_id))
                        <a href="{{ route('properties.edit', $property->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>تعديل
                        </a>
                        <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('متأكد من الحذف؟')">
                                <i class="fas fa-trash"></i>حذف
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body text-center py-5">
                    <i class="fas fa-home fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">لا توجد عقارات حالياً</h5>
                    <p class="text-gray-500 mb-4">ابدأ بإضافة أول عقار الآن</p>
                    !can('create property')
                       <a href="{{ route('properties.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> أضف أول عقار
                    </a>
                    !nedcan
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($properties->hasPages())
    <div class="d-flex justify-content-center">
        {{ $properties->links() }}
    </div>
    @endif
</div>
@endsection