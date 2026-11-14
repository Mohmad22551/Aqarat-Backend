<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReactInvoiceController extends Controller
{
   public function index(Request $request): Response
{
    $user = $request->user();

    abort_unless(
        $user &&
        (
            $user->role === 'user' ||
            $user->hasRole('user')
        ),
        403,
        'غير مصرح لك بمشاهدة الفواتير.'
    );

    $contractIds = \App\Models\Contract::query()
        ->where('user_id', $user->id)
        ->pluck('id');

    $invoices = Invoice::query()
        ->with([
            'contract',
            'contract.property',
        ])
        ->whereIn('contract_id', $contractIds)
        ->latest()
        ->paginate(10);

 

    return Inertia::render('User/Invoices/Index', [
        'invoices' => $invoices,
    ]);
}

    public function show(
    Request $request,
    Invoice $invoice
): Response {
    $user = $request->user();

    abort_unless(
        $user &&
        (
            $user->role === 'user' ||
            $user->hasRole('user')
        ),
        403,
        'غير مصرح لك بمشاهدة الفاتورة.'
    );

    $invoice->load([
        'contract',
        'contract.property',
    ]);

    abort_unless(
        $invoice->contract &&
        (int) $invoice->contract->user_id === (int) $user->id,
        403,
        'هذه الفاتورة لا تخص حسابك.'
    );

    return Inertia::render('User/Invoices/Show', [
        'invoice' => $invoice,
    ]);
}
}