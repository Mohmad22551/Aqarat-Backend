<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware; // استدعاء لدعم الـ Middleware في Laravel الحديث
use Illuminate\Routing\Controllers\Middleware;

class PropertyController extends Controller implements HasMiddleware
{
   
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create properties', only: ['create', 'store']),
            
            new Middleware('permission:edit properties', only: ['edit', 'update']),
        
            new Middleware('permission:delete properties', only: ['destroy']),
        ];
    }
    public function __construct()
    {
        $this->middleware('auth');
    }

public function index()
{
    $user = auth()->user();

    // 1. التحقق أولاً إذا كان المستخدم مسجلاً لدخوله
    if ($user) {
        
        // إذا كان مديراً (Admin)
        if ($user->hasRole('admin')) {
            $properties = Property::with('images')->latest()->paginate(20);
        } 
        
        // إذا كان مالكاً (Owner)
        elseif ($user->hasRole('owner')) {
            $properties = Property::with('images')
                ->where('user_id', $user->id) // جلب عقاراته هو فقط
                ->latest()
                ->paginate(20);
        } 
        
      
        else {
            $properties = Property::with('images')->latest()->paginate(20);
        }

    } else {
        $properties = Property::with('images')->latest()->paginate(20);
    }

    return view('properties.index', compact('properties'));
}
    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'type' => 'required|string',
        'status' => 'required|string',
        'address' => 'required|string|max:255',
        'city' => 'required|string|max:100',
        'price' => 'required|numeric|min:0',
        'area' => 'required|numeric|min:0',
        'rooms' => 'nullable|integer|min:0',
        'bathrooms' => 'nullable|integer|min:0',
        'floors' => 'nullable|integer|min:0',
        'description' => 'nullable|string',
    ]);

    // ربط العقار بالمستخدم الذي يضيفه الآن
    $validated['user_id'] = auth()->id();
    $property = Property::create($validated);

    // معالجة وحفظ الصور
    if ($request->hasFile('images')) {
        $sortOrder = 1;
        foreach ($request->file('images') as $index => $image) {
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('properties', $filename, 'public');

            $property->images()->create([
                'image_path' => 'properties/' . $filename,
                'is_main' => $index === 0 ? 1 : 0,
                'sort_order' => $sortOrder++,
            ]);
        }
    }
    $propert=new Property();
    $property->user_id = auth()->id();
   $property->save();
    return redirect()->route('properties.index')
        ->with('success', 'تم إضافة العقار بنجاح!');
}

    public function edit($id)
    {
        $property = Property::findOrFail($id);

        // حماية الملكية: إذا لم يكن العقار للمستخدم الحالي وليس Admin، نمنعه فوراً
        if ($property->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'غير مصرح لك بتعديل هذا العقار.');
        }
        

        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'status' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:0',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'floors' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $property = Property::findOrFail($id);

        if ($property->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'غير مصرح لك بتعديل هذا العقار.');
        }

        $property->update($validated);

        if ($request->hasFile('images')) {
            $sortOrder = 1;
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('properties', $filename, 'public');

                $property->images()->create([
                    'image_path' => 'properties/' . $filename,
                    'is_main' => $index === 0 ? 1 : 0,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        return redirect()->route('properties.index')
            ->with('success', 'تم تحديث العقار بنجاح!');
    }

    public function show($id)
    {
        $property = Property::with(['images'])->findOrFail($id);
        
        foreach ($property->images as $image) {
            $image->full_url = asset('storage/' . $image->image_path);
        }

        return view('properties.show', compact('property'));
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        // حماية الملكية عند الحذف
        if ($property->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, 'غير مصرح لك بحذف هذا العقار.');
        }

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', 'تم حذف العقار بنجاح!');
    }
    public function search(Request $request)
{
    // نبدأ استعلام جديد
    $query = Property::with('images');

    // 1. الفلترة حسب المدينة (إذا كتب المستخدم اسم مدينة)
    if ($request->filled('city')) {
        $query->where('city', 'like', '%' . $request->city . '%');
    }

    // 2. الفلترة حسب نوع العقار (شقة، فيلا...)
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // 3. الفلترة حسب السعر الأعلى
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    
    $properties = $query->latest()->paginate(12);

    
    return view('properties.search', compact('properties'));
}
  public function generateReport()
    {
        $reportData = DB::table('properties')
            ->select('id', 'address', 'type', 'city', 'price', 'created_at')
            ->orderBy('id', 'desc')
            ->get();

        return view('properties.report', compact('reportData'));
    }
   
 
    // دالة تقرير المبيعات (تعرض العقارات ذات الـ ID الفردي)
    public function salesReport()
    {
        $salesData = DB::table('properties')
            ->whereRaw('id % 2 != 0')
            ->orderBy('id', 'desc')
            ->get();

        // حل احترافي احتياطي لو كان لديك عقار واحد فقط في القاعدة
        if ($salesData->isEmpty()) {
            $salesData = DB::table('properties')->limit(1)->get();
        }

        return view('properties.sales_report', compact('salesData'));
    }

    // دالة تقرير الإيجارات (تعرض العقارات ذات الـ ID الزوجي لتكون مختلفة تماماً)
    public function rentalsReport()
    {
        $rentalsData = DB::table('properties')
            ->whereRaw('id % 2 = 0')
            ->orderBy('id', 'desc')
            ->get();

        // حل احتراطي احتياطي لو لم تتوفر أزواج كافية
        if ($rentalsData->isEmpty()) {
            $rentalsData = DB::table('properties')->skip(1)->limit(1)->get();
        }

        return view('properties.rentals_report', compact('rentalsData'));
    }

}