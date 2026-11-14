<?php

namespace App\Http\Controllers\Admin;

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
        $user && (
            $user->role === 'admin' ||
            $user->hasRole('admin')
        ),
        403,
        'غير مصرح لك بالدخول إلى لوحة المدير.'
    );

    return Inertia::render('Dashboard/Admin', [
        'statistics' => [
            'properties' => [
                'total' => Property::count(),

                'pending' => Property::where(
                    'approval_status',
                    'pending'
                )->count(),

                'approved' => Property::where(
                    'approval_status',
                    'approved'
                )->count(),

                'rejected' => Property::where(
                    'approval_status',
                    'rejected'
                )->count(),

                'available' => Property::where(
                    'status',
                    'متاح'
                )->count(),

                'sold' => Property::where(
                    'status',
                    'مباع'
                )->count(),

                'rented' => Property::where(
                    'status',
                    'مؤجر'
                )->count(),
            ],

            'inquiries' => [
                'total' => PropertyInquiry::count(),

                'new' => PropertyInquiry::where(
                    'status',
                    'new'
                )->count(),

                'accepted' => PropertyInquiry::where(
                    'status',
                    'accepted'
                )->count(),
            ],

            'contracts' => [
                'total' => Contract::count(),

                'draft' => Contract::where(
                    'status',
                    'draft'
                )->count(),

                'active' => Contract::where(
                    'status',
                    'active'
                )->count(),
            ],

            'invoices' => [
                'total' => Invoice::count(),

                'unpaid' => Invoice::where(
                    'status',
                    'unpaid'
                )->count(),

                'paid' => Invoice::where(
                    'status',
                    'paid'
                )->count(),

                'paid_amount' => Invoice::where(
                    'status',
                    'paid'
                )->sum('amount'),
            ],
        ],
    ]);
}
}