<?php

namespace App\Http\Controllers\Owner;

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
            $user?->role === 'owner',
            403,
            'غير مصرح لك بالدخول إلى لوحة صاحب العقار.'
        );

        $propertyIds = Property::query()
            ->where('user_id', $user->id)
            ->pluck('id');

        $invoiceQuery = Invoice::query()
            ->whereHas('contract', function ($query) use ($propertyIds) {
                $query->whereIn('property_id', $propertyIds);
            });

        return Inertia::render('Dashboard/Owner', [
            'statistics' => [
                'properties' => [
                    'total' => Property::where(
                        'user_id',
                        $user->id
                    )->count(),

                    'available' => Property::where(
                        'user_id',
                        $user->id
                    )
                        ->where('status', 'متاح')
                        ->count(),

                    'sold' => Property::where(
                        'user_id',
                        $user->id
                    )
                        ->where('status', 'مباع')
                        ->count(),

                    'rented' => Property::where(
                        'user_id',
                        $user->id
                    )
                        ->where('status', 'مؤجر')
                        ->count(),
                ],

                'inquiries' => [
                    'total' => PropertyInquiry::where(
                        'owner_id',
                        $user->id
                    )->count(),

                    'new' => PropertyInquiry::where(
                        'owner_id',
                        $user->id
                    )
                        ->where('status', 'new')
                        ->count(),

                    'accepted' => PropertyInquiry::where(
                        'owner_id',
                        $user->id
                    )
                        ->where('status', 'accepted')
                        ->count(),

                    'converted' => PropertyInquiry::where(
                        'owner_id',
                        $user->id
                    )
                        ->where('status', 'converted')
                        ->count(),
                ],

                'contracts' => [
                    'total' => Contract::whereIn(
                        'property_id',
                        $propertyIds
                    )->count(),

                    'draft' => Contract::whereIn(
                        'property_id',
                        $propertyIds
                    )
                        ->where('status', 'draft')
                        ->count(),

                    'active' => Contract::whereIn(
                        'property_id',
                        $propertyIds
                    )
                        ->where('status', 'active')
                        ->count(),
                ],

                'invoices' => [
                    'total' => (clone $invoiceQuery)->count(),

                    'unpaid' => (clone $invoiceQuery)
                        ->where('status', 'unpaid')
                        ->count(),

                    'paid' => (clone $invoiceQuery)
                        ->where('status', 'paid')
                        ->count(),

                    'cancelled' => (clone $invoiceQuery)
                        ->where('status', 'cancelled')
                        ->count(),

                    'paid_amount' => (float) (clone $invoiceQuery)
                        ->where('status', 'paid')
                        ->sum('amount'),
                ],
            ],
        ]);
    }
}