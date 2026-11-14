<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::with('property')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return inertia('User/Inquiries/Index', [
            'inquiries' => $inquiries,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Inquiry::create([
            'user_id' => auth()->id(),
            'property_id' => $validated['property_id'],
            'phone' => $validated['phone'],
            'message' => $validated['message'] ?? null,
            'status' => 'new',
        ]);

        return redirect()
            ->route('user.inquiries.index')
            ->with('success', 'تم إرسال الطلب بنجاح.');
    }

  public function show(Inquiry $inquiry)
{
    abort_unless(
        $inquiry->user_id === auth()->id(),
        403
    );

    $inquiry->load([
        'user',
        'property.images',
    ]);

    return inertia('User/Inquiries/Show', [
        'inquiry' => $inquiry,
    ]);
}
}