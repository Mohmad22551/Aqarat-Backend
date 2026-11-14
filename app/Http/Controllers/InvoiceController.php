<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\User;
use App\Notifications\SystemNotification;

class InvoiceController extends Controller
{
    /**
     * التحقق من أن المستخدم أدمن.
     */
    private function ensureAdmin(
        Request $request,
        string $message
    ): void {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->role === 'admin' ||
                $user->hasRole('admin')
            ),
            403,
            $message
        );
    }

    /**
     * عرض الفواتير القديمة باستخدام Blade.
     */
    public function index(Request $request)
    {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بمشاهدة الفواتير.'
        );

        $invoices = Invoice::query()
            ->with([
                'contract.property',
                'contract.user',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.invoices.index',
            compact('invoices')
        );
    }

    /**
     * صفحة إضافة فاتورة باستخدام Blade.
     */
    public function create(Request $request)
    {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بإضافة فاتورة.'
        );

        $contracts = Contract::query()
            ->with([
                'property',
                'user',
            ])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view(
            'admin.invoices.create',
            compact('contracts')
        );
    }

    /**
     * حفظ فاتورة جديدة.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بإضافة فاتورة.'
        );

        $validated = $request->validate([
            'contract_id' => [
                'required',
                'exists:contracts,id',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'payment_date' => [
                'nullable',
                'date',
            ],
        ], [
            'contract_id.required' =>
                'يجب اختيار العقد.',

            'contract_id.exists' =>
                'العقد المحدد غير موجود.',

            'amount.required' =>
                'مبلغ الفاتورة مطلوب.',

            'amount.numeric' =>
                'مبلغ الفاتورة يجب أن يكون رقماً.',

            'amount.min' =>
                'مبلغ الفاتورة يجب أن يكون أكبر من صفر.',

            'payment_date.date' =>
                'تاريخ الدفع غير صالح.',
        ]);

        $contract = Contract::findOrFail(
            $validated['contract_id']
        );

        if ($contract->status !== 'active') {
            return back()
                ->withErrors([
                    'contract_id' =>
                        'لا يمكن إنشاء فاتورة لعقد غير نشط.',
                ])
                ->withInput();
        }

        $invoice = Invoice::create([
            'contract_id' =>
                $validated['contract_id'],

            'amount' =>
                $validated['amount'],

            'payment_date' =>
                $validated['payment_date'] ?? null,

            'status' =>
                !empty($validated['payment_date'])
                    ? 'paid'
                    : 'unpaid',
        ]);
        $contract->load('property');

$customer = User::find(
    $contract->user_id
);

$customer?->notify(
    new SystemNotification(
        type: 'invoice',
        title: 'فاتورة جديدة',
        message:
            'تم إصدار فاتورة جديدة رقم #' .
            $invoice->id .
            ' بقيمة ' .
            number_format($invoice->amount) .
            ' ل.س.',
        url:
            '/user/react-invoices/' .
            $invoice->id
    )
);

$owner = User::find(
    $contract->property?->user_id
);

$owner?->notify(
    new SystemNotification(
        type: 'invoice',
        title: 'فاتورة جديدة لعقد عقارك',
        message:
            'تم إصدار الفاتورة رقم #' .
            $invoice->id .
            ' للعقد رقم #' .
            $contract->id .
            '.',
        url:
            '/owner/react-invoices/' .
            $invoice->id
    )
);

        return redirect()
            ->route(
                'admin.react.invoices.show',
                $invoice
            )
            ->with(
                'success',
                'تم إنشاء الفاتورة بنجاح.'
            );
    }

    /**
     * عرض تفاصيل الفاتورة باستخدام Blade.
     */
    public function show(
        Request $request,
        Invoice $invoice
    ) {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بمشاهدة الفاتورة.'
        );

        $invoice->load([
            'contract.property',
            'contract.user',
        ]);

        return view(
            'admin.invoices.show',
            compact('invoice')
        );
    }

    /**
     * صفحة تعديل الفاتورة باستخدام Blade.
     */
    public function edit(
        Request $request,
        Invoice $invoice
    ) {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بتعديل الفاتورة.'
        );

      

        $contracts = Contract::query()
            ->with([
                'property',
                'user',
            ])
            ->where(function ($query) use ($invoice) {
                $query
                    ->where('status', 'active')
                    ->orWhere(
                        'id',
                        $invoice->contract_id
                    );
            })
            ->latest()
            ->get();

        return view(
            'admin.invoices.edit',
            compact('invoice', 'contracts')
        );
    }

    /**
     * تحديث الفاتورة.
     */
    public function update(
        Request $request,
        Invoice $invoice
    ) {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بتعديل الفاتورة.'
        );

       

        $validated = $request->validate([
            'contract_id' => [
                'required',
                'exists:contracts,id',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'payment_date' => [
                'nullable',
                'date',
            ],
        ], [
            'contract_id.required' =>
                'يجب اختيار العقد.',

            'contract_id.exists' =>
                'العقد المحدد غير موجود.',

            'amount.required' =>
                'مبلغ الفاتورة مطلوب.',

            'amount.numeric' =>
                'مبلغ الفاتورة يجب أن يكون رقماً.',

            'amount.min' =>
                'مبلغ الفاتورة يجب أن يكون أكبر من صفر.',

            'payment_date.date' =>
                'تاريخ الدفع غير صالح.',
        ]);

        $contract = Contract::findOrFail(
            $validated['contract_id']
        );

        $isCurrentContract =
            $contract->id === $invoice->contract_id;

        if (
            $contract->status !== 'active' &&
            !$isCurrentContract
        ) {
            return back()
                ->withErrors([
                    'contract_id' =>
                        'لا يمكن ربط الفاتورة بعقد غير نشط.',
                ])
                ->withInput();
        }

        $invoice->update([
            'contract_id' =>
                $validated['contract_id'],

            'amount' =>
                $validated['amount'],

            'payment_date' =>
                $validated['payment_date'] ?? null,

            'status' =>
                !empty($validated['payment_date'])
                    ? 'paid'
                    : 'unpaid',
        ]);

        return redirect()
            ->route(
                'admin.react.invoices.show',
                $invoice
            )
            ->with(
                'success',
                'تم تعديل الفاتورة بنجاح.'
            );
    }

    /**
     * تسجيل الفاتورة كمدفوعة.
     */
    public function markAsPaid(
        Request $request,
        Invoice $invoice
    ) {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بتسجيل الدفع.'
        );

     

        if ($invoice->status === 'paid') {
            return back()->with(
                'error',
                'الفاتورة مدفوعة مسبقاً.'
            );
        }

        $validated = $request->validate([
            'payment_date' => [
                'required',
                'date',
            ],
        ], [
            'payment_date.required' =>
                'تاريخ الدفع مطلوب.',

            'payment_date.date' =>
                'تاريخ الدفع غير صالح.',
        ]);

        $invoice->update([
            'status' => 'paid',
            'payment_date' =>
                $validated['payment_date'],
        ]);
        $invoice->load(
    'contract.property'
);

$customer = User::find(
    $invoice->contract?->user_id
);

$customer?->notify(
    new SystemNotification(
        type: 'invoice',
        title: 'تم تسجيل دفع الفاتورة',
        message:
            'تم تسجيل الفاتورة رقم #' .
            $invoice->id .
            ' كمدفوعة.',
        url:
            '/user/react-invoices/' .
            $invoice->id
    )
);

$owner = User::find(
    $invoice->contract
        ?->property
        ?->user_id
);

$owner?->notify(
    new SystemNotification(
        type: 'invoice',
        title: 'تم دفع الفاتورة',
        message:
            'تم تسجيل دفع الفاتورة رقم #' .
            $invoice->id .
            '.',
        url:
            '/owner/react-invoices/' .
            $invoice->id
    )
);

        return back()->with(
            'success',
            'تم تسجيل دفع الفاتورة بنجاح.'
        );
    }

  
  
    /**
     * حذف الفاتورة.
     */
    public function destroy(
        Request $request,
        Invoice $invoice
    ) {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بحذف الفاتورة.'
        );

        $invoice->delete();

        return redirect()
            ->route(
                'admin.react.invoices.index'
            )
            ->with(
                'success',
                'تم حذف الفاتورة بنجاح.'
            );
    }

    /**
     * قائمة فواتير الأدمن باستخدام React/Inertia.
     */
    public function reactIndex(
        Request $request
    ): Response {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بمشاهدة الفواتير.'
        );

        $allowedStatuses = [
            'all',
            'unpaid',
            'paid',
            
        ];

        $status = $request
            ->string('status')
            ->toString();

        $search = trim(
            $request
                ->string('search')
                ->toString()
        );

        $query = Invoice::query()
            ->with([
                'contract.property',
                'contract.user:id,name,email',
            ])
            ->latest();

        if (
            $status !== '' &&
            in_array(
                $status,
                $allowedStatuses,
                true
            )
        ) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(
                function ($invoiceQuery) use ($search) {
                    $invoiceQuery
                        ->whereHas(
                            'contract.user',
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
                            'contract.property',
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

                    if (is_numeric($search)) {
                        $invoiceQuery
                            ->orWhere(
                                'id',
                                (int) $search
                            )
                            ->orWhere(
                                'contract_id',
                                (int) $search
                            );
                    }
                }
            );
        }

        return Inertia::render(
            'Invoices/Index',
            [
                'invoices' => $query
                    ->paginate(10)
                    ->withQueryString(),

                'filters' => [
                    'status' => $status,
                    'search' => $search,
                ],

                'counts' => [
                    'all' =>
                        Invoice::count(),

                    'unpaid' =>
                        Invoice::query()
                            ->where(
                                'status',
                                'unpaid'
                            )
                            ->count(),

                    'paid' =>
                        Invoice::query()
                            ->where(
                                'status',
                                'paid'
                            )
                            ->count(),

                  
                ],

                'totals' => [
                    'all' =>
                        Invoice::sum('amount'),

                    'unpaid' =>
                        Invoice::query()
                            ->where(
                                'status',
                                'unpaid'
                            )
                            ->sum('amount'),

                    'paid' =>
                        Invoice::query()
                            ->where(
                                'status',
                                'paid'
                            )
                            ->sum('amount'),
                ],
            ]
        );
    }

    /**
     * صفحة إنشاء فاتورة باستخدام React/Inertia.
     */
    public function reactCreate(
        Request $request
    ): Response {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بإضافة فاتورة.'
        );

        $contracts = Contract::query()
            ->with([
                'property',
                'user:id,name,email',
            ])
            ->where('status', 'active')
            ->latest()
            ->get();

        return Inertia::render(
            'Invoices/Create',
            [
                'contracts' => $contracts,

                'selectedContractId' =>
                    $request->contract_id,
            ]
        );
    }

    /**
     * تفاصيل الفاتورة باستخدام React/Inertia.
     */
    public function reactShow(
        Request $request,
        Invoice $invoice
    ): Response {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بمشاهدة الفاتورة.'
        );

        $invoice->load([
            'contract.property',
            'contract.user:id,name,email',
        ]);

        return Inertia::render(
            'Invoices/Show',
            [
                'invoice' => $invoice,
            ]
        );
    }

    /**
     * تعديل الفاتورة باستخدام React/Inertia.
     */
    public function reactEdit(
        Request $request,
        Invoice $invoice
    ): Response {
        $this->ensureAdmin(
            $request,
            'غير مصرح لك بتعديل الفاتورة.'
        );

      

        $invoice->load([
            'contract.property',
            'contract.user:id,name,email',
        ]);

        $contracts = Contract::query()
            ->with([
                'property',
                'user:id,name,email',
            ])
            ->where(
                function ($query) use ($invoice) {
                    $query
                        ->where(
                            'status',
                            'active'
                        )
                        ->orWhere(
                            'id',
                            $invoice->contract_id
                        );
                }
            )
            ->latest()
            ->get();

        return Inertia::render(
            'Invoices/Edit',
            [
                'invoice' => $invoice,
                'contracts' => $contracts,
            ]
        );
    }
}