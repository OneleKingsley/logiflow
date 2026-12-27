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

        $selectedPlan = $plans->firstWhere('slug', 'plan_growth') ?? $plans->first();

        return view('public.request-access', compact('plans', 'selectedPlan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:160'],
            'legal_name'   => ['nullable', 'string', 'max:160'],
            'full_name'    => ['required', 'string', 'max:160'],
            'email'        => ['required', 'email', 'max:160'],
            'phone'        => ['required', 'string', 'min:7', 'max:40'],
            'plan_id'      => ['required', 'exists:plans,id'],
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $reference = 'LFX-' . Str::upper(Str::random(8));

        $companyRequest = CompanyRequest::create([
            'company_name'      => $validated['company_name'],
            'legal_name'        => $validated['legal_name'] ?: null,
            'full_name'        => $validated['full_name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'plan_id'           => $plan->id,
            'payment_method'    => 'bank_transfer',
            'payment_status'    => 'pending_verification',
            'payment_reference' => $reference,
            'payment_amount'    => $plan->price,
            'status'            => 'pending',
        ]);

        AuditLog::create([
            'tenant_id'  => null,
            'actor'      => $validated['full_name'],
            'actor_role' => 'guest',
            'action'     => 'request.create',
            'resource'   => 'request ' . $reference,
        ]);

        return redirect()->route('request-access.confirmation', ['ref' => $reference]);
    }

    public function confirmation(string $ref): View
    {
        $settings = \App\Models\PlatformPaymentSetting::current();

        return view('public.request-confirmation', compact('ref', 'settings'));
    }

    // No Paystack callback/webhook handlers needed for manual bank transfer.
}