<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware; // استدعاء لدعم الـ Middleware في Laravel الحديث
use Illuminate\Routing\Controllers\Middleware;
use App\Models\User;
use App\Notifications\SystemNotification;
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

   public function index(Request $request)
{
    $user = $request->user();

    $query = Property::query()
        ->with('images')
        ->latest();

    if ($user->role === 'admin') {
        
    } elseif ($user->role === 'owner') {
        
        $query->where('user_id', $user->id);
    } else {
        
        $query->where('approval_status', 'approved');
    }

    $properties = $query->paginate(12);

    return view('properties.index', compact('properties'));
}
    public function create()
    {
        $user = auth()->user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'owner'], true),
            403,
            'غير مصرح لك بإضافة عقار.'
        );

        return view('properties.create');
    }
    public function store(Request $request)
{
    $user = $request->user();
    abort_unless(
        in_array($user->role, ['admin', 'owner'], true),
        403,
        'غير مصرح لك بإضافة عقار.'
    );

    $validated = $request->validate([
    'type' => [
        'required',
        'string',
        'max:100',
    ],

    'purpose' => [
        'required',
        'in:sale,rent',
    ],

    'address' => [
        'required',
        'string',
        'max:255',
    ],

    'city' => [
        'required',
        'string',
        'max:100',
    ],

    'price' => [
        'required',
        'numeric',
        'min:1',
    ],

    'rent_period' => [
        'nullable',
        'required_if:purpose,rent',
        'in:monthly,yearly',
    ],

    'area' => [
        'required',
        'numeric',
        'min:0',
    ],

    'rooms' => [
        'nullable',
        'integer',
        'min:0',
    ],

    'bathrooms' => [
        'nullable',
        'integer',
        'min:0',
    ],

    'floors' => [
        'nullable',
        'integer',
        'min:0',
    ],

    'description' => [
        'nullable',
        'string',
    ],

    'images' => [
        'nullable',
        'array',
    ],

    'images.*' => [
        'image',
        'mimes:jpg,jpeg,png,webp',
        'max:5120',
    ],
]);
if ($validated['purpose'] === 'sale') {
    $validated['rent_period'] = null;
}

    // بيانات تُحدد من السيرفر وليست من النموذج
    $validated['user_id'] = $user->id;
    $validated['status'] = 'متاح';
$validated['currency'] = 'SYP';
    // عقار الأدمن مقبول مباشرة، وعقار المالك يحتاج موافقة
    $validated['approval_status'] = $user->role === 'admin'
        ? 'approved'
        : 'pending';

    $property = Property::create($validated);
    
if ($user->role === 'owner') {
    $admins = User::query()
        ->where('role', 'admin')
        ->get();

    foreach ($admins as $admin) {
        $admin->notify(
            new SystemNotification(
                type: 'property',
                title: 'عقار جديد بانتظار المراجعة',
                message:
                    'أضاف ' .
                    $user->name .
                    ' عقاراً جديداً رقم #' .
                    $property->id .
                    ' ويحتاج إلى مراجعة.',
                url: '/admin/react-properties?status=pending'
            )
        );
    }
}
    // معالجة الصور
    if ($request->hasFile('images')) {
        $sortOrder = 1;

        foreach ($request->file('images') as $index => $image) {
            $filename = time()
                . '_'
                . uniqid()
                . '.'
                . $image->getClientOriginalExtension();

            $image->storeAs(
                'properties',
                $filename,
                'public'
            );

            $property->images()->create([
                'image_path' => 'properties/' . $filename,
                'is_main' => $index === 0,
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    $message = $user->role === 'admin'
        ? 'تمت إضافة العقار ونشره بنجاح.'
        : 'تمت إضافة العقار وإرساله إلى الأدمن للمراجعة.';

    if ($user->role === 'admin') {
    return redirect()
        ->route(
            'admin.react.properties.index',
            [
                'status' => 'all',
            ]
        )
        ->with(
            'success',
            'تمت إضافة العقار ونشره بنجاح.'
        );
}

return redirect()
    ->route('owner.react.properties.index')
    ->with(
        'success',
        'تمت إضافة العقار وإرساله إلى الأدمن للمراجعة.'
    );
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
            'purpose' => 'required|in:sale,rent',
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
        $validated['currency'] = 'ل.س';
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

    if (
        $property->user_id !== auth()->id() &&
        !auth()->user()->hasRole('admin')
    ) {
        abort(
            403,
            'غير مصرح لك بحذف هذا العقار.'
        );
    }
     $hasContracts = \App\Models\Contract::query()
        ->where('property_id', $property->id)
        ->exists();

    if ($hasContracts) {
        return back()->with(
            'error',
            'لا يمكن حذف العقار لأنه مرتبط بعقد.'
        );
    }

    $owner = User::find($property->user_id);

    $propertyId = $property->id;

    foreach ($property->images as $image) {
        Storage::disk('public')
            ->delete($image->image_path);
    }

    $property->delete();

    if (
        auth()->user()->role === 'admin' &&
        $owner
    ) {
        $owner->notify(
            new SystemNotification(
                type: 'property',
                title: 'تم حذف عقارك',
                message:
                    'قام الأدمن بحذف العقار رقم #' .
                    $propertyId .
                    '.',
                url: '/owner/react-properties'
            )
        );
    }

    return redirect()
        ->route('properties.index')
        ->with(
            'success',
            'تم حذف العقار بنجاح!'
        );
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
 public function generateReport(Request $request)
{
    abort_unless(
        $request->user()?->role === 'admin',
        403,
        'التقارير متاحة للأدمن فقط.'
    );

    $month = (int) $request->input(
        'month',
        now()->month
    );

    $year = (int) $request->input(
        'year',
        now()->year
    );

    $city = trim(
        (string) $request->input('city', '')
    );

    if ($month < 1 || $month > 12) {
        $month = now()->month;
    }

    // المحافظات الموجودة فعلياً بالعقارات
    $cities = Property::query()
        ->whereNotNull('city')
        ->where('city', '!=', '')
        ->distinct()
        ->orderBy('city')
        ->pluck('city');

    $query = Property::query()
        ->with('user:id,name,email')
        ->whereYear('created_at', $year)
        ->whereMonth('created_at', $month);

    // إذا اختار محافظة
    if ($city !== '') {
        $query->where('city', $city);
    }

    $reportData = $query
        ->latest()
        ->get();

    $totalProperties = $reportData->count();

    $salesCount = $reportData
        ->where('purpose', 'sale')
        ->count();

    $rentalsCount = $reportData
        ->where('purpose', 'rent')
        ->count();

    $approvedCount = $reportData
        ->where('approval_status', 'approved')
        ->count();

    $totalValue = $reportData->sum('price');

    return view(
        'properties.report',
        compact(
            'reportData',
            'totalProperties',
            'salesCount',
            'rentalsCount',
            'approvedCount',
            'totalValue',
            'month',
            'year',
            'city',
            'cities'
        )
    );
}

    // دالة تقرير المبيعات (تعرض العقارات ذات الـ ID الفردي)
  
public function salesReport()
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'التقارير متاحة للأدمن فقط.'
    );

    $salesData = Property::query()
        ->with('user:id,name,email')
        ->where('purpose', 'sale')
        ->latest()
        ->get();

    $salesCount = $salesData->count();

    $totalSalesValue = $salesData->sum('price');

    return view('properties.sales_report', compact(
        'salesData',
        'salesCount',
        'totalSalesValue'
    ));
}

    // دالة تقرير الإيجارات (تعرض العقارات ذات الـ ID الزوجي لتكون مختلفة تماماً)
  
public function rentalsReport()
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'التقارير متاحة للأدمن فقط.'
    );

    $rentalsData = Property::query()
        ->with('user:id,name,email')
        ->where('purpose', 'rent')
        ->latest()
        ->get();

    $rentalsCount = $rentalsData->count();

    $totalRentalsValue = $rentalsData->sum('price');

    return view('properties.rentals_report', compact(
        'rentalsData',
        'rentalsCount',
        'totalRentalsValue'
    ));
}
  public function approve(
    Request $request,
    Property $property
) {
    abort_unless(
        $request->user()->role === 'admin',
        403,
        'غير مصرح لك بالموافقة على العقارات.'
    );

    $property->update([
        'approval_status' => 'approved',
    ]);

    $owner = User::find($property->user_id);

    if ($owner) {
        $owner->notify(
            new SystemNotification(
                type: 'property',
                title: 'تمت الموافقة على العقار',
                message:
                    'تمت الموافقة على العقار رقم #' .
                    $property->id .
                    ' وأصبح منشوراً للمستخدمين.',
                url: '/owner/react-properties'
            )
        );
    }

    return back()->with(
        'success',
        'تمت الموافقة على العقار ونشره بنجاح.'
    );
}

 public function reject(
    Request $request,
    Property $property
) {
    abort_unless(
        $request->user()->role === 'admin',
        403,
        'غير مصرح لك برفض العقارات.'
    );

    $property->update([
        'approval_status' => 'rejected',
    ]);

    $owner = User::find($property->user_id);

    if ($owner) {
        $owner->notify(
            new SystemNotification(
                type: 'property',
                title: 'تم رفض العقار',
                message:
                    'تم رفض العقار رقم #' .
                    $property->id .
                    ' من قبل الإدارة.',
                url: '/owner/react-properties'
            )
        );
    }

    return back()->with(
        'success',
        'تم رفض العقار.'
    );
}
public function governoratesReport(Request $request)
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403,
        'التقارير متاحة للأدمن فقط.'
    );

    $selectedGovernorate = trim(
        (string) $request->query('governorate', '')
    );

    $governorates = Property::query()
        ->whereNotNull('city')
        ->where('city', '!=', '')
        ->distinct()
        ->orderBy('city')
        ->pluck('city');

    $query = Property::query()
        ->with('user:id,name,email')
        ->latest();

    if ($selectedGovernorate !== '') {
        $query->where(
            'city',
            $selectedGovernorate
        );
    }

    $properties = $query->get();

    $governorateStats = Property::query()
        ->select(
            'city',
            DB::raw('COUNT(*) as total'),
            DB::raw("
                SUM(
                    CASE
                        WHEN purpose = 'sale'
                        THEN 1
                        ELSE 0
                    END
                ) as sales_count
            "),
            DB::raw("
                SUM(
                    CASE
                        WHEN purpose = 'rent'
                        THEN 1
                        ELSE 0
                    END
                ) as rentals_count
            "),
            DB::raw('SUM(price) as total_value')
        )
        ->whereNotNull('city')
        ->where('city', '!=', '')
        ->groupBy('city')
        ->orderBy('city')
        ->get();

    return view(
        'properties.governorates_report',
        compact(
            'properties',
            'governorates',
            'governorateStats',
            'selectedGovernorate'
        )
    );
}
}