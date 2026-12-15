<?php

namespace App\Http\Controllers\Dashboard\Trms;

use App\Http\Controllers\Controller;
use App\Models\TrmsRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $query = TrmsRegistration::query()->latest();

        if ($status = $request->string('status')->toString()) {
            $query->where('review_status', $status);
        }

        if ($search = trim($request->string('q')->toString())) {
            $query->where(function ($w) use ($search) {
                $w->where('registration_id', 'like', "%{$search}%")
                  ->orWhere('proposed_title', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->paginate(15)->withQueryString();

        return view('dashboard.trms.registrations.index', compact('registrations'));
    }

    public function show(TrmsRegistration $registration): View
    {
        return view('dashboard.trms.registrations.show', compact('registration'));
    }

    public function updateReview(Request $request, TrmsRegistration $registration)
    {
        $validated = $request->validate([
            'review_status'         => ['required', 'in:Submitted,Under Technical Review,Revision Required,Approved,Rejected'],
            'revised_title'         => ['nullable', 'string', 'max:300'],
            'approved_title'        => ['nullable', 'string', 'max:300'],
            'committee_comments'    => ['nullable', 'string', 'max:5000'],
            'message_to_researcher' => ['nullable', 'string', 'max:5000'],
        ]);

        $validated['updated_by'] = $request->user()->id;
        $registration->update($validated);

        return redirect()
            ->route('dashboard.trms.show', $registration)
            ->with('success', 'Review saved.');
    }
}