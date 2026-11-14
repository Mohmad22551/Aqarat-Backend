<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReactInvoiceController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            $user?->role === 'owner',
            403,
            'غير مصرح لك بمشاهدة الفواتير.'
        );

        $invoices = Invoice::query()
            ->with([
                'contract.property',
                'contract.user:id,name,email',
            ])
            ->whereHas(
                'contract.property',
                function ($query) use ($user) {
                    $query->where(
                        'user_id',
                        $user->id
                    );
                }
            )
            ->latest()
            ->paginate(10);

        return Inertia::render(
            'Owner/Invoices/Index',
            [
                'invoices' => $invoices,
            ]
        );
    }

    public function show(
        Request $request,
        Invoice $invoice
    ): Response {
        $user = $request->user();

        $invoice->load([
            'contract.property',
            'contract.user:id,name,email',
        ]);

        abort_unless(
            $user?->role === 'owner' &&
            (int) $invoice->contract?->property?->user_id ===
                (int) $user->id,
            403,
            'هذه الفاتورة لا ترتبط بأحد عقاراتك.'
        );

        return Inertia::render(
            'Owner/Invoices/Show',
            [
                'invoice' => $invoice,
            ]
        );
    }

    public function markAsPaid(
        Request $request,
        Invoice $invoice
    ): RedirectResponse {
        $user = $request->user();

        $invoice->load([
            'contract.property',
            'contract.user',
        ]);

        // فقط مالك العقار المرتبط بالفاتورة
        abort_unless(
            $user?->role === 'owner' &&
            (int) $invoice->contract?->property?->user_id ===
                (int) $user->id,
            403,
            'غير مصرح لك بتأكيد دفع هذه الفاتورة.'
        );

        // إذا كانت مدفوعة مسبقاً
        if ($invoice->status === 'paid') {
            return back()->with(
                'error',
                'تم تسجيل هذه الفاتورة كمدفوعة مسبقاً.'
            );
        }

        // لا نقبل أي حالة غير غير مدفوعة
        if ($invoice->status !== 'unpaid') {
            return back()->with(
                'error',
                'لا يمكن تسجيل دفع هذه الفاتورة.'
            );
        }

        $invoice->update([
            'status' => 'paid',
            'payment_date' => now()->toDateString(),
        ]);

        return back()->with(
            'success',
            'تم تأكيد استلام قيمة الفاتورة بنجاح.'
        );
    }
}