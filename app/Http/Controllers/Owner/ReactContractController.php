<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Property;
use App\Models\PropertyInquiry;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ReactContractController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | عرض عقود المالك
    |--------------------------------------------------------------------------
    */
    public function index(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            $user?->role === 'owner',
            403,
            'غير مصرح لك بمشاهدة العقود.'
        );

        $contracts = Contract::query()
            ->with([
                'property:id,user_id,type,city,address,purpose,status',
                'user:id,name,email',
            ])
            ->whereHas('property', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        return Inertia::render('Owner/Contracts/Index', [
            'contracts' => $contracts,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة إنشاء عقد مبدئي
    |--------------------------------------------------------------------------
    */
    public function create(Request $request): Response
    {
        $owner = $request->user();

        abort_unless(
            $owner?->role === 'owner',
            403,
            'غير مصرح لك بإنشاء عقد.'
        );

        /*
         * فقط طلبات الاهتمام المقبولة
         * والمرتبطة بعقارات هذا المالك
         */
        $inquiries = PropertyInquiry::query()
            ->join(
                'properties',
                'property_inquiries.property_id',
                '=',
                'properties.id'
            )
            ->join(
                'users',
                'property_inquiries.sender_id',
                '=',
                'users.id'
            )
            ->where('properties.user_id', $owner->id)
            ->where('property_inquiries.status', 'accepted')
            ->select([
                'property_inquiries.id',
                'property_inquiries.property_id',
                'property_inquiries.sender_id',

                'properties.type as property_type',
                'properties.city as property_city',
                'properties.address as property_address',
                'properties.purpose as property_purpose',
                'properties.price as property_price',
                'properties.currency as property_currency',

                'users.name as customer_name',
                'users.email as customer_email',
            ])
            ->latest('property_inquiries.created_at')
            ->get();

        return Inertia::render(
            'Owner/Contracts/Create',
            [
                'inquiries' => $inquiries,

                'selectedInquiryId' =>
                    $request->integer('inquiry_id') ?: null,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ العقد كمسودة
    |--------------------------------------------------------------------------
    */
    public function store(Request $request): RedirectResponse
    {
        $owner = $request->user();

        abort_unless(
            $owner?->role === 'owner',
            403,
            'غير مصرح لك بإنشاء عقد.'
        );

        $validated = $request->validate([
            'inquiry_id' => [
                'required',
                'integer',
                'exists:property_inquiries,id',
            ],

            'rental_details' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'financial_terms' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ], [
            'inquiry_id.required' =>
                'يجب اختيار طلب الاهتمام.',

            'start_date.required' =>
                'تاريخ بداية العقد مطلوب.',

            'end_date.after_or_equal' =>
                'تاريخ النهاية يجب أن يكون بعد تاريخ البداية.',
        ]);

        $contract = DB::transaction(
            function () use ($validated, $owner) {

                /*
                 * نقفل الطلب أثناء إنشاء العقد
                 * لمنع تحويله أكثر من مرة
                 */
                $inquiry = PropertyInquiry::query()
                    ->lockForUpdate()
                    ->findOrFail($validated['inquiry_id']);

                if ($inquiry->status !== 'accepted') {
                    throw ValidationException::withMessages([
                        'inquiry_id' =>
                            'هذا الطلب لم يعد متاحاً لإنشاء عقد.',
                    ]);
                }

                /*
                 * نتأكد أن العقار فعلاً للمالك الحالي
                 */
                $property = Property::query()
                    ->whereKey($inquiry->property_id)
                    ->where('user_id', $owner->id)
                    ->first();

                if (! $property) {
                    throw ValidationException::withMessages([
                        'inquiry_id' =>
                            'طلب الاهتمام لا يرتبط بأحد عقاراتك.',
                    ]);
                }

                /*
                 * العميل يؤخذ من الطلب نفسه
                 * ولا نسمح للمالك باختيار مستخدم مختلف
                 */
                $customer = User::query()
                    ->whereKey($inquiry->sender_id)
                    ->where('role', 'user')
                    ->first();

                if (! $customer) {
                    throw ValidationException::withMessages([
                        'inquiry_id' =>
                            'بيانات العميل المرتبط بالطلب غير صالحة.',
                    ]);
                }

                $isRent = in_array(
                    $property->purpose,
                    [
                        'rent',
                        'إيجار',
                        'للإيجار',
                    ],
                    true
                );

                if (
                    $isRent &&
                    empty($validated['end_date'])
                ) {
                    throw ValidationException::withMessages([
                        'end_date' =>
                            'تاريخ الانتهاء مطلوب لعقد الإيجار.',
                    ]);
                }

                /*
                 * لا نسمح بوجود عقد جاري آخر لنفس العقار
                 */
                $hasExistingContract = Contract::query()
                    ->where(
                        'property_id',
                        $property->id
                    )
                    ->whereIn(
                        'status',
                        [
                            'draft',
                            'pending',
                            'active',
                        ]
                    )
                    ->exists();

                if ($hasExistingContract) {
                    throw ValidationException::withMessages([
                        'inquiry_id' =>
                            'يوجد عقد قائم أو قيد المراجعة لهذا العقار.',
                    ]);
                }

                /*
                 * إنشاء مسودة فقط
                 * لا نغير حالة العقار إلى مباع/مؤجر
                 */
                $contract = Contract::create([
                    'property_id' =>
                        $property->id,

                    'user_id' =>
                        $customer->id,

                    'rental_details' =>
                        $validated['rental_details'] ?? null,

                    'financial_terms' =>
                        $validated['financial_terms'] ?? null,

                    'start_date' =>
                        $validated['start_date'],

                    'end_date' =>
                        $isRent
                            ? ($validated['end_date'] ?? null)
                            : null,

                    'status' => 'draft',
                ]);

                /*
                 * الطلب أصبح مرتبطاً بعقد
                 */
                $inquiry->update([
                    'status' => 'converted',
                ]);

                return $contract;
            }
        );

        return redirect()
            ->route(
                'owner.react.contracts.show',
                $contract
            )
            ->with(
                'success',
                'تم إنشاء مسودة العقد بنجاح. يمكنك مراجعتها ثم إرسالها للإدارة.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | عرض العقد
    |--------------------------------------------------------------------------
    */
    public function show(
        Request $request,
        Contract $contract
    ): Response {
        $owner = $request->user();

        $contract->load([
            'property',
            'user:id,name,email',
        ]);

        abort_unless(
            $owner?->role === 'owner' &&
            (int) $contract->property?->user_id ===
            (int) $owner->id,
            403,
            'هذا العقد لا يرتبط بأحد عقاراتك.'
        );

        return Inertia::render(
            'Owner/Contracts/Show',
            [
                'contract' => $contract,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة تعديل المسودة
    |--------------------------------------------------------------------------
    */
    public function edit(
        Request $request,
        Contract $contract
    ): Response {
        $owner = $request->user();

        $contract->load([
            'property',
            'user:id,name,email',
        ]);

        abort_unless(
            $owner?->role === 'owner' &&
            (int) $contract->property?->user_id ===
            (int) $owner->id,
            403,
            'غير مصرح لك بتعديل هذا العقد.'
        );

        /*
         * المالك يعدل فقط المسودة أو العقد المرفوض
         */
        abort_unless(
            in_array(
                $contract->status,
                ['draft', 'rejected'],
                true
            ),
            403,
            'لا يمكن تعديل العقد بعد إرساله للإدارة أو اعتماده.'
        );

        return Inertia::render(
            'Owner/Contracts/Edit',
            [
                'contract' => $contract,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ تعديلات المسودة
    |--------------------------------------------------------------------------
    */
    public function update(
        Request $request,
        Contract $contract
    ): RedirectResponse {
        $owner = $request->user();

        $contract->load('property');

        abort_unless(
            $owner?->role === 'owner' &&
            (int) $contract->property?->user_id ===
            (int) $owner->id,
            403,
            'غير مصرح لك بتعديل هذا العقد.'
        );

        abort_unless(
            in_array(
                $contract->status,
                ['draft', 'rejected'],
                true
            ),
            403,
            'لا يمكن تعديل هذا العقد حالياً.'
        );

        $validated = $request->validate([
            'rental_details' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'financial_terms' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $isRent = in_array(
            $contract->property->purpose,
            [
                'rent',
                'إيجار',
                'للإيجار',
            ],
            true
        );

        if (
            $isRent &&
            empty($validated['end_date'])
        ) {
            return back()
                ->withErrors([
                    'end_date' =>
                        'تاريخ الانتهاء مطلوب لعقد الإيجار.',
                ])
                ->withInput();
        }

        $contract->update([
            'rental_details' =>
                $validated['rental_details'] ?? null,

            'financial_terms' =>
                $validated['financial_terms'] ?? null,

            'start_date' =>
                $validated['start_date'],

            'end_date' =>
                $isRent
                    ? ($validated['end_date'] ?? null)
                    : null,

            /*
             * إذا كان مرفوضاً وعدله المالك
             * يرجع لمسودة
             */
            'status' => 'draft',
        ]);

        return redirect()
            ->route(
                'owner.react.contracts.show',
                $contract
            )
            ->with(
                'success',
                'تم حفظ تعديلات العقد بنجاح.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | إرسال العقد إلى الأدمن
    |--------------------------------------------------------------------------
    */
    public function submitForApproval(
        Request $request,
        Contract $contract
    ): RedirectResponse {
        $owner = $request->user();

        $contract->load('property');

        abort_unless(
            $owner?->role === 'owner' &&
            (int) $contract->property?->user_id ===
            (int) $owner->id,
            403,
            'غير مصرح لك بإرسال هذا العقد.'
        );

        if (
            ! in_array(
                $contract->status,
                ['draft', 'rejected'],
                true
            )
        ) {
            return back()->with(
                'error',
                'هذا العقد تم إرساله مسبقاً أو لا يمكن إرساله حالياً.'
            );
        }

        $contract->update([
            'status' => 'pending',
        ]);

        /*
         * إشعار جميع المدراء
         */
        $admins = User::query()
            ->where('role', 'admin')
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new SystemNotification(
                    type: 'contract',
                    title: 'عقد جديد بانتظار المراجعة',
                    message:
                        'قام مالك العقار بإرسال العقد رقم #' .
                        $contract->id .
                        ' للمراجعة والاعتماد.',
                    url:
                        '/admin/react-contracts/' .
                        $contract->id
                )
            );
        }

        return back()->with(
            'success',
            'تم إرسال العقد إلى الإدارة للمراجعة.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | طباعة العقد
    |--------------------------------------------------------------------------
    */
    public function print(
        Request $request,
        Contract $contract
    ) {
        $contract->load([
            'property',
            'user',
        ]);

        abort_unless(
            $request->user()?->role === 'owner' &&
            (int) $contract->property?->user_id ===
            (int) $request->user()->id,
            403,
            'غير مصرح لك بطباعة هذا العقد.'
        );

        return view(
            'admin.contracts.print',
            compact('contract')
        );
    }
}