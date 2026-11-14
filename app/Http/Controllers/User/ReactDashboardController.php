<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReactDashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            $user &&
            (
                $user->role === 'user' ||
                $user->hasRole('user')
            ),
            403,
            'غير مصرح لك بالدخول إلى لوحة المستخدم.'
        );

        $inquiriesQuery = PropertyInquiry::query()
            ->where('sender_id', $user->id);

        $contractsQuery = Contract::query()
            ->where('user_id', $user->id);

        $invoicesQuery = Invoice::query()
            ->whereHas('contract', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });

        $recentContracts = Contract::query()
            ->with('property')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $recentInvoices = Invoice::query()
            ->with([
                'contract',
                'contract.property',
            ])
            ->whereHas('contract', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard/User', [
            'statistics' => [
               'properties' => [
    'available' => Property::query()
        ->where('approval_status', 'approved')
        ->whereIn('status', [
            'متاح',
            'available',
        ])
        ->count(),
],
                'inquiries' => [
                    'total' => (clone $inquiriesQuery)->count(),

                    'new' => (clone $inquiriesQuery)
                        ->where('status', 'new')
                        ->count(),

                    'accepted' => (clone $inquiriesQuery)
                        ->where('status', 'accepted')
                        ->count(),

                    'converted' => (clone $inquiriesQuery)
                        ->where('status', 'converted')
                        ->count(),

                    'rejected' => (clone $inquiriesQuery)
                        ->where('status', 'rejected')
                        ->count(),
                ],

                'contracts' => [
                    'total' => (clone $contractsQuery)->count(),

                    'active' => (clone $contractsQuery)
                        ->where('status', 'active')
                        ->count(),

                    'completed' => (clone $contractsQuery)
                        ->where('status', 'completed')
                        ->count(),

                    'cancelled' => (clone $contractsQuery)
                        ->where('status', 'cancelled')
                        ->count(),
                ],

                'invoices' => [
                    'total' => (clone $invoicesQuery)->count(),

                    'paid' => (clone $invoicesQuery)
                        ->where('status', 'paid')
                        ->count(),

                    'unpaid' => (clone $invoicesQuery)
                        ->where('status', 'unpaid')
                        ->count(),

                    'cancelled' => (clone $invoicesQuery)
                        ->where('status', 'cancelled')
                        ->count(),

                    'total_amount' => (clone $invoicesQuery)
                        ->sum('amount'),

                    'paid_amount' => (clone $invoicesQuery)
                        ->where('status', 'paid')
                        ->sum('amount'),

                    'unpaid_amount' => (clone $invoicesQuery)
                        ->where('status', 'unpaid')
                        ->sum('amount'),
                ],
            ],

            'recentContracts' => $recentContracts,
            'recentInvoices' => $recentInvoices,
        ]);
    }
}