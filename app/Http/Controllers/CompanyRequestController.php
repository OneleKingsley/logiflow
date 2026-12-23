<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\CompanyRequest;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyRequestController extends Controller
{
    public function create(): View
    {
        $plans = Plan::query()
            ->where('active', true)
            ->orderBy('price')
            ->get();

        $selectedPlan = $plans->firstWhere('id', 'plan_growth') ?? $plans->first();

        return view('public.request-access', compact('plans', 'selectedPlan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name'   => ['required', 'string', 'max:160'],
            'legal_name'     => ['nullable', 'string', 'max:160'],
            'full_name'      => ['required', 'string', 'max:160'],
            'email'          => ['required', 'email', 'max:160'],
            'phone'          => ['required', 'string', 'min:7', 'max:40'],
            'plan_id'        => ['required', 'exists:plans,id'],
            'payment_method' => ['required', 'in:card,transfer'],
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $txnRef = 'TXN-' . random_int(10000, 99999);

        $companyRequest = CompanyRequest::create([
            'id'                => 'req_' . Str::lower(Str::random(8)),
            'company_name'      => $validated['company_name'],
            'legal_name'        => $validated['legal_name'] ?: null,
            'full_name'         => $validated['full_name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'plan_id'           => $plan->id,
            'payment_status'    => 'paid',
            'payment_reference' => $txnRef,
            'payment_amount'    => $plan->price,
            'status'            => 'pending',
            'reviewed_by'       => null,
            'reviewed_at'       => null,
            'notes'             => null,
        ]);

        AuditLog::create([
            'tenant_id'  => null,
            'actor'      => $validated['full_name'],
            'actor_role' => 'guest',
            'action'     => 'request.create',
            'resource'   => 'request ' . $txnRef,
        ]);

        return redirect()
            ->route('request-access.create')
            ->with('submitted_request', [
                'id'    => $companyRequest->id,
                'ref'   => $txnRef,
                'email' => $companyRequest->email,
            ]);
    }
}