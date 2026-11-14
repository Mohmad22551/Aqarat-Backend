<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Property;
use App\Models\PropertyInquiry;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $query = Contract::with([
            'property',
            'user',
        ])->latest();

        $allowedStatuses = [
            'draft',
            'active',
            'completed',
            'expired',
            'cancelled',
        ];

        if (
            $request->filled('status') &&
            in_array(
                $request->status,
                $allowedStatuses,
                true
            )
        ) {
            $query->where(
                'status',
                $request->status
            );
        }

        $contracts = $query->get();

        return view(
            'admin.contracts.index',
            compact('contracts')
        );
    }

  public function reactIndex(Request $request): Response
{
    $user = $request->user();

    abort_unless(
        $user && (
            $user->role === 'admin' ||
            $user->hasRole('admin')
        ),
        403,
        'غير مصرح لك بمشاهدة العقود.'
    );

 $allowedStatuses = [
    'all',
    'pending',
    'active',
    'rejected',
    'completed',
    'expired',
    'cancelled',
];

    // الافتراضي للأدمن: العقود المنتظرة للمراجعة
    $status = $request->string('status')->toString();

 if (
    $status === '' ||
    ! in_array(
        $status,
        $allowedStatuses,
        true
    )
) {
    $status = 'all';
}

    if (! in_array($status, $allowedStatuses, true)) {
        $status = 'pending';
    }

    $search = trim(
        $request->string('search')->toString()
    );

    $query = Contract::query()
        ->with([
            'property:id,user_id,type,city,address,purpose,status,price,currency',
            'user:id,name,email',
        ])
        ->latest();

    if ($status !== 'all') {
        $query->where('status', $status);
    }

    if ($search !== '') {
        $query->where(function ($contractQuery) use ($search) {

            if (is_numeric($search)) {
                $contractQuery->orWhere(
                    'id',
                    (int) $search
                );
            }

            $contractQuery
                ->orWhereHas(
                    'user',
                    function ($userQuery) use ($search) {
                        $userQuery
                            ->where(
                                'name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            );
                    }
                )
                ->orWhereHas(
                    'property',
                    function ($propertyQuery) use ($search) {
                        $propertyQuery
                            ->where(
                                'type',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'city',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'address',
                                'like',
                                "%{$search}%"
                            );
                    }
                );
        });
    }

    return Inertia::render('Contracts/Index', [
        'contracts' => $query
            ->paginate(10)
            ->withQueryString(),

        'filters' => [
            'status' => $status,
            'search' => $search,
        ],

        'counts' => [
            'all' => Contract::count(),

            'draft' => Contract::where(
                'status',
                'draft'
            )->count(),

            'pending' => Contract::where(
                'status',
                'pending'
            )->count(),

            'active' => Contract::where(
                'status',
                'active'
            )->count(),

            'rejected' => Contract::where(
                'status',
                'rejected'
            )->count(),

            'completed' => Contract::where(
                'status',
                'completed'
            )->count(),

            'expired' => Contract::where(
                'status',
                'expired'
            )->count(),

            'cancelled' => Contract::where(
                'status',
                'cancelled'
            )->count(),
        ],
    ]);
}
    public function create(
        Request $request
    ): Response {
        $inquiry = null;

        if ($request->filled('inquiry_id')) {
            $inquiry = PropertyInquiry::query()
                ->with([
                    'property',
                    'sender',
                ])
                ->findOrFail(
                    $request->integer(
                        'inquiry_id'
                    )
                );
        }

        return Inertia::render(
            'Admin/Contract/Create',
            [
                'properties' =>
                    Property::query()
                        ->where(
                            'approval_status',
                            'approved'
                        )
                        ->get(),

                'users' =>
                    User::query()
                        ->where(
                            'role',
                            'user'
                        )
                        ->get(),

                'inquiry' => $inquiry,
            ]
        );
    }

    public function store(
        Request $request
    ) {
        $validated = $request->validate(
            [
                'property_id' => [
                    'required',
                    'integer',
                    'exists:properties,id',
                ],

                'user_id' => [
                    'required',
                    'integer',
                    'exists:users,id',
                ],

                'inquiry_id' => [
                    'nullable',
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
            ],
            [
                'property_id.required' =>
                    'اختر العقار.',

                'property_id.exists' =>
                    'العقار المحدد غير موجود.',

                'user_id.required' =>
                    'اختر العميل.',

                'user_id.exists' =>
                    'العميل المحدد غير موجود.',

                'inquiry_id.exists' =>
                    'طلب الاهتمام غير موجود.',

                'start_date.required' =>
                    'أدخل تاريخ بداية العقد.',

                'start_date.date' =>
                    'تاريخ بداية العقد غير صالح.',

                'end_date.date' =>
                    'تاريخ نهاية العقد غير صالح.',

                'end_date.after_or_equal' =>
                    'تاريخ النهاية يجب أن يكون بعد تاريخ البداية.',
            ]
        );

        $property = Property::query()
            ->findOrFail(
                $validated['property_id']
            );

        $isRent = in_array(
            $property->purpose,
            [
                'rent',
                'إيجار',
                'للإيجار',
            ],
            true
        );

        $isSale = in_array(
            $property->purpose,
            [
                'sale',
                'بيع',
                'للبيع',
            ],
            true
        );

        if (!$isRent && !$isSale) {
            return back()
                ->withErrors([
                    'property_id' =>
                        'غرض العقار غير معروف.',
                ])
                ->withInput();
        }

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

        $inquiry = null;

        if (
            !empty(
                $validated['inquiry_id']
            )
        ) {
            $inquiry =
                PropertyInquiry::query()
                    ->whereKey(
                        $validated[
                            'inquiry_id'
                        ]
                    )
                    ->where(
                        'property_id',
                        $validated[
                            'property_id'
                        ]
                    )
                    ->where(
                        'sender_id',
                        $validated['user_id']
                    )
                    ->whereIn(
                        'status',
                        [
                            'new',
                            'accepted',
                        ]
                    )
                    ->first();

            if (!$inquiry) {
                return back()
                    ->withErrors([
                        'inquiry_id' =>
                            'طلب الاهتمام غير صالح أو تم تحويله سابقًا.',
                    ])
                    ->withInput();
            }
        }

        $contract = DB::transaction(
            function () use (
                $validated,
                $property,
                $inquiry,
                $isRent
            ) {
                $contract =
                    Contract::create([
                        'property_id' =>
                            $validated[
                                'property_id'
                            ],

                        'user_id' =>
                            $validated[
                                'user_id'
                            ],

                        'rental_details' =>
                            $validated[
                                'rental_details'
                            ] ?? null,

                        'financial_terms' =>
                            $validated[
                                'financial_terms'
                            ] ?? null,

                        'start_date' =>
                            $validated[
                                'start_date'
                            ],

                        'end_date' =>
                            $isRent
                                ? (
                                    $validated[
                                        'end_date'
                                    ] ?? null
                                )
                                : null,

                        'status' => 'draft',
                    ]);

                if ($inquiry) {
                    $inquiry->update([
                        'status' =>
                            'converted',
                    ]);
                }

                $property->update([
                    'status' =>
                        $isRent
                            ? 'مؤجر'
                            : 'مباع',
                ]);

                return $contract;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | إشعار العميل بإنشاء العقد
        |--------------------------------------------------------------------------
        */

        $customer = User::find(
            $contract->user_id
        );

        $customer?->notify(
            new SystemNotification(
                type: 'contract',
                title: 'تم إنشاء عقد جديد',
                message:
                    'تم إنشاء عقد جديد لك رقم #' .
                    $contract->id .
                    ' وهو بانتظار اعتماد الإدارة.',
                url:
                    '/user/react-contracts/' .
                    $contract->id
            )
        );

        /*
        |--------------------------------------------------------------------------
        | إشعار صاحب العقار
        |--------------------------------------------------------------------------
        */

        $owner = User::find(
            $property->user_id
        );

        $owner?->notify(
            new SystemNotification(
                type: 'contract',
                title: 'تم إنشاء عقد لعقارك',
                message:
                    'تم إنشاء العقد رقم #' .
                    $contract->id .
                    ' للعقار رقم #' .
                    $property->id .
                    '.',
                url:
                    '/owner/react-contracts/' .
                    $contract->id
            )
        );

        return redirect()
            ->route(
                'admin.react.contracts.show',
                [
                    'contract' =>
                        $contract->id,
                ]
            )
            ->with(
                'success',
                $inquiry
                    ? 'تم إنشاء العقد وتحويل طلب الاهتمام بنجاح.'
                    : 'تم إنشاء العقد بنجاح.'
            );
    }

    public function show(
        Contract $contract
    ) {
        $contract->load([
            'property',
            'user',
        ]);

        return view(
            'admin.contracts.show',
            compact('contract')
        );
    }

    public function edit(
        Contract $contract
    ) {
        $properties =
            Property::orderBy(
                'address'
            )->get();

        $users =
            User::orderBy(
                'name'
            )->get();

        return view(
            'admin.contracts.edit',
            compact(
                'contract',
                'properties',
                'users'
            )
        );
    }

    public function update(
        Request $request,
        Contract $contract
    ) {
        $validated = $request->validate(
            [
                'property_id' => [
                    'required',
                    'exists:properties,id',
                ],

                'user_id' => [
                    'required',
                    'exists:users,id',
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

                'status' => [
                    'required',
                    'in:draft,active,completed,expired,cancelled',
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
            ],
            [
                'property_id.required' =>
                    'يرجى اختيار العقار.',

                'property_id.exists' =>
                    'العقار المحدد غير موجود.',

                'user_id.required' =>
                    'يرجى اختيار العميل.',

                'user_id.exists' =>
                    'العميل المحدد غير موجود.',

                'start_date.required' =>
                    'تاريخ البداية مطلوب.',

                'start_date.date' =>
                    'تاريخ البداية غير صحيح.',

                'end_date.date' =>
                    'تاريخ الانتهاء غير صحيح.',

                'end_date.after_or_equal' =>
                    'تاريخ الانتهاء يجب أن يكون بعد تاريخ البداية أو مساوياً له.',

                'status.required' =>
                    'حالة العقد مطلوبة.',

                'status.in' =>
                    'حالة العقد غير صحيحة.',
            ]
        );

        $property =
            Property::findOrFail(
                $validated['property_id']
            );

        if (
            $property->purpose ===
                'rent' &&
            empty(
                $validated['end_date']
            )
        ) {
            return back()
                ->withErrors([
                    'end_date' =>
                        'تاريخ الانتهاء مطلوب لعقد الإيجار.',
                ])
                ->withInput();
        }

        if (
            $validated['status'] ===
            'active'
        ) {
            $hasAnotherActiveContract =
                Contract::query()
                    ->where(
                        'property_id',
                        $validated[
                            'property_id'
                        ]
                    )
                    ->where(
                        'status',
                        'active'
                    )
                    ->where(
                        'id',
                        '!=',
                        $contract->id
                    )
                    ->exists();

            if (
                $hasAnotherActiveContract
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'property_id' =>
                            'يوجد عقد نشط آخر مرتبط بهذا العقار.',
                    ]);
            }
        }

        DB::transaction(
            function () use (
                $contract,
                $validated,
                $property
            ) {
                $contract->update([
                    'property_id' =>
                        $validated[
                            'property_id'
                        ],

                    'user_id' =>
                        $validated[
                            'user_id'
                        ],

                    'rental_details' =>
                        $validated[
                            'rental_details'
                        ] ?? null,

                    'financial_terms' =>
                        $validated[
                            'financial_terms'
                        ] ?? null,

                    'start_date' =>
                        $validated[
                            'start_date'
                        ],

                    'end_date' =>
                        $property->purpose ===
                        'rent'
                            ? (
                                $validated[
                                    'end_date'
                                ] ?? null
                            )
                            : null,

                    'status' =>
                        $validated['status'],
                ]);

                if (
                    $contract->status ===
                    'active'
                ) {
                    $propertyStatus =
                        $property->purpose ===
                        'sale'
                            ? 'مباع'
                            : 'مؤجر';

                    $property->update([
                        'status' =>
                            $propertyStatus,
                    ]);
                }
            }
        );

        return redirect()
            ->route(
                'admin.react.contracts.show',
                $contract
            )
            ->with(
                'success',
                'تم تعديل العقد بنجاح.'
            );
    }

    public function cancel(
        Contract $contract
    ) {
        DB::transaction(
            function () use (
                $contract
            ) {
                if (
                    $contract->status !==
                    'cancelled'
                ) {
                    $contract->update([
                        'status' =>
                            'cancelled',
                    ]);
                }

                $hasAnotherActiveContract =
                    Contract::where(
                        'property_id',
                        $contract
                            ->property_id
                    )
                        ->where(
                            'id',
                            '!=',
                            $contract->id
                        )
                        ->where(
                            'status',
                            'active'
                        )
                        ->exists();

                if (
                    !$hasAnotherActiveContract &&
                    $contract->property
                ) {
                    $contract
                        ->property()
                        ->update([
                            'status' =>
                                'متاح',
                        ]);
                }
            }
        );

        /*
        |--------------------------------------------------------------------------
        | إشعار العميل بإلغاء العقد
        |--------------------------------------------------------------------------
        */

        $customer = User::find(
            $contract->user_id
        );

        $customer?->notify(
            new SystemNotification(
                type: 'contract',
                title: 'تم إلغاء العقد',
                message:
                    'تم إلغاء العقد رقم #' .
                    $contract->id .
                    '.',
                url:
                    '/user/react-contracts/' .
                    $contract->id
            )
        );

        /*
        |--------------------------------------------------------------------------
        | إشعار المالك
        |--------------------------------------------------------------------------
        */

        $contract->load('property');

        $owner = User::find(
            $contract
                ->property
                ?->user_id
        );

        $owner?->notify(
            new SystemNotification(
                type: 'contract',
                title: 'تم إلغاء عقد لعقارك',
                message:
                    'تم إلغاء العقد رقم #' .
                    $contract->id .
                    '.',
                url:
                    '/owner/react-contracts/' .
                    $contract->id
            )
        );

        return back()->with(
            'success',
            'تم إلغاء العقد وإعادة العقار إلى متاح.'
        );
    }

    public function print(
        Contract $contract
    ) {
        $contract->load([
            'property',
            'user',
        ]);

        return view(
            'admin.contracts.print',
            compact('contract')
        );
    }

    public function approve(
        Contract $contract
    ) {
        if (
            auth()->user()->role !==
            'admin'
        ) {
            abort(
                403,
                'غير مصرح لك باعتماد العقود.'
            );
        }

       if ($contract->status !== 'pending') {
    return back()->with(
        'error',
        'يمكن اعتماد العقود المرسلة للمراجعة فقط.'
    );
}
        $hasActiveContract =
            Contract::query()
                ->where(
                    'property_id',
                    $contract->property_id
                )
                ->where(
                    'status',
                    'active'
                )
                ->where(
                    'id',
                    '!=',
                    $contract->id
                )
                ->exists();

        if ($hasActiveContract) {
            return back()->with(
                'error',
                'يوجد عقد نشط آخر مرتبط بهذا العقار.'
            );
        }

        DB::transaction(
            function () use (
                $contract
            ) {
                $contract->update([
                    'status' => 'active',
                ]);

                $propertyStatus =
                    $contract
                        ->property
                        ->purpose ===
                    'sale'
                        ? 'مباع'
                        : 'مؤجر';

                $contract
                    ->property()
                    ->update([
                        'status' =>
                            $propertyStatus,
                    ]);
            }
        );

        $contract->load('property');

        /*
        |--------------------------------------------------------------------------
        | إشعار العميل باعتماد العقد
        |--------------------------------------------------------------------------
        */

        $customer = User::find(
            $contract->user_id
        );

        $customer?->notify(
            new SystemNotification(
                type: 'contract',
                title: 'تم اعتماد العقد',
                message:
                    'تم اعتماد وتفعيل العقد رقم #' .
                    $contract->id .
                    '.',
                url:
                    '/user/react-contracts/' .
                    $contract->id
            )
        );

        /*
        |--------------------------------------------------------------------------
        | إشعار صاحب العقار
        |--------------------------------------------------------------------------
        */

        $owner = User::find(
            $contract
                ->property
                ?->user_id
        );

        $owner?->notify(
            new SystemNotification(
                type: 'contract',
                title: 'تم تفعيل العقد',
                message:
                    'تم اعتماد العقد رقم #' .
                    $contract->id .
                    ' المرتبط بعقارك.',
                url:
                    '/owner/react-contracts/' .
                    $contract->id
            )
        );

        return back()->with(
            'success',
            'تم اعتماد العقد وتفعيله بنجاح.'
        );
    }
    public function reject(Contract $contract): RedirectResponse
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'غير مصرح لك برفض العقود.');
    }

    if ($contract->status !== 'pending') {
        return back()->with(
            'error',
            'يمكن رفض العقود قيد المراجعة فقط.'
        );
    }

    $contract->update([
        'status' => 'rejected',
    ]);

    return back()->with(
        'success',
        'تم رفض العقد وإعادته إلى المالك للتعديل.'
    );
}

    public function reactShow(
        Request $request,
        Contract $contract
    ): Response {
        abort_unless(
            $request->user()?->role ===
                'admin',
            403,
            'غير مصرح لك بمشاهدة العقد.'
        );

        $contract->load([
            'property',
            'user:id,name,email',
        ]);

        return Inertia::render(
            'Contracts/Show',
            [
                'contract' =>
                    $contract,
            ]
        );
    }

    public function reactCreate(
        Request $request
    ): Response {
        abort_unless(
            $request->user()?->role ===
                'admin',
            403
        );

        $inquiry = null;

        if (
            $request->filled(
                'inquiry_id'
            )
        ) {
            $inquiry =
                PropertyInquiry::query()
                    ->whereKey(
                        $request
                            ->inquiry_id
                    )
                    ->where(
                        'status',
                        'accepted'
                    )
                    ->firstOrFail();
        }

        $selectedPropertyId =
            $inquiry?->property_id ??
            $request->property_id;

        $selectedUserId =
            $inquiry?->sender_id ??
            $request->user_id;

        $selectedInquiryId =
            $inquiry?->id ??
            $request->inquiry_id;

        $properties =
            Property::query()
                ->where(
                    function ($query) use (
                        $selectedPropertyId
                    ) {
                        $query->whereIn(
                            'status',
                            [
                                'متاح',
                                'متاح للبيع',
                                'متاح للإيجار',
                                'available',
                            ]
                        );

                        if (
                            $selectedPropertyId
                        ) {
                            $query->orWhere(
                                'id',
                                $selectedPropertyId
                            );
                        }
                    }
                )
                ->latest()
                ->get([
                    'id',
                    'type',
                    'address',
                    'purpose',
                ]);

        $users =
            User::query()
                ->where(
                    'role',
                    'user'
                )
                ->orderBy(
                    'name'
                )
                ->get([
                    'id',
                    'name',
                    'email',
                ]);

        return Inertia::render(
            'Contracts/Create',
            [
                'properties' =>
                    $properties,

                'users' =>
                    $users,

                'selected' => [
                    'property_id' =>
                        $selectedPropertyId,

                    'user_id' =>
                        $selectedUserId,

                    'inquiry_id' =>
                        $selectedInquiryId,
                ],
            ]
        );
    }

    public function reactEdit(
        Request $request,
        Contract $contract
    ): Response {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->role ===
                    'admin' ||
                $user->hasRole(
                    'admin'
                )
            ),
            403,
            'غير مصرح لك بتعديل العقد.'
        );

        $contract->load([
            'property',
            'user:id,name,email',
        ]);

        $properties =
            Property::query()
                ->latest()
                ->get([
                    'id',
                    'type',
                    'city',
                    'address',
                    'purpose',
                    'status',
                ]);

        $users =
            User::query()
                ->where(
                    function ($query) use (
                        $contract
                    ) {
                        $query
                            ->where(
                                'role',
                                'user'
                            )
                            ->orWhere(
                                'id',
                                $contract
                                    ->user_id
                            );
                    }
                )
                ->orderBy(
                    'name'
                )
                ->get([
                    'id',
                    'name',
                    'email',
                ]);

        return Inertia::render(
            'Contracts/Edit',
            [
                'contract' =>
                    $contract,

                'properties' =>
                    $properties,

                'users' =>
                    $users,
            ]
        );
    }

    public function destroy(
        Request $request,
        Contract $contract
    ): RedirectResponse {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->role ===
                    'admin' ||
                $user->hasRole(
                    'admin'
                )
            ),
            403,
            'غير مصرح لك بحذف العقود.'
        );

        if (
            !in_array(
                $contract->status,
                [
                    'draft',
                    'cancelled',
                ],
                true
            )
        ) {
            return back()->with(
                'error',
                'لا يمكن حذف عقد نشط أو مكتمل أو منتهي. قم بإلغائه أولاً.'
            );
        }

        if (
            $contract
                ->invoices()
                ->exists()
        ) {
            return back()->with(
                'error',
                'لا يمكن حذف العقد لأنه مرتبط بفواتير.'
            );
        }

        $contract->delete();

        return redirect()
            ->route(
                'admin.react.contracts.index'
            )
            ->with(
                'success',
                'تم حذف العقد بنجاح.'
            );
    }
}