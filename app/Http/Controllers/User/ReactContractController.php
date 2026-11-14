<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

 class ReactContractController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        abort_unless(
            $user?->role === 'user',
            403,
            'غير مصرح لك بمشاهدة العقود.'
        );

        $contracts = Contract::query()
            ->with([
                'property:id,type,city,address,purpose,status,currency',
            ])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return Inertia::render('User/Contracts/Index', [
            'contracts' => $contracts,
        ]);
    }

    public function show(
        Request $request,
        Contract $contract
    ): Response {
        $user = $request->user();

        abort_unless(
            $user?->role === 'user' &&
            (int) $contract->user_id === (int) $user->id,
            403,
            'هذا العقد لا يخص حسابك.'
        );

        $contract->load('property');

        return Inertia::render('User/Contracts/Show', [
            'contract' => $contract,
        ]);
    }
}