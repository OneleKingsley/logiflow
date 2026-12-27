<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlatformPaymentSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PaymentSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified', 'tenant-context', 'role:super_admin']);
    }

    public function index()
    {
        $settings = PlatformPaymentSetting::current();

        return view('admin.payment-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = PlatformPaymentSetting::current();

        $validated = $request->validate([
            'bank_name' => ['nullable', 'string', 'max:255'],
            'account_name' => ['nullable', 'string', 'max:255', 'default:Tech Solution Hub'],
            'account_number' => ['nullable', 'string', 'max:50'],
            'bank_code_or_sort_code' => ['nullable', 'string', 'max:50'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'payment_instructions' => ['nullable', 'string'],
            'updated_by' => ['nullable', 'exists:users,id'],
        ]);

        $settings->bank_name = $validated['bank_name'];
        $settings->account_name = $validated['account_name'] ?? 'Tech Solution Hub';
        $settings->account_number = $validated['account_number'];
        $settings->bank_code_or_sort_code = $validated['bank_code_or_sort_code'];
        $settings->support_email = $validated['support_email'];
        $settings->whatsapp_number = $validated['whatsapp_number'];
        $settings->payment_instructions = $validated['payment_instructions'];

        if ($validated['updated_by']) {
            $settings->updated_by = $validated['updated_by'];
        }

        $settings->save();

        // Log the update
        $user = $request->user();
        $userId = $user?->id ?? null;

        try {
            \DB::table('audit_logs')->insert([
                'action' => 'platform.payment_settings.update',
                'resource' => 'platform_payment_settings',
                'actor' => $user?->full_name ?? $user?->name ?? $user?->email ?? 'Super Admin',
                'actor_role' => $user?->role ?? 'super_admin',
                'at' => now(),
            ]);
        } catch (\Exception $e) {
            // Guard against missing columns in older DBs
        }

        // Invalidate any cached settings
        // Cache::tags(['platform_payment_settings'])->forget();

        return redirect()->route('admin.payment-settings.index')
            ->with('success', 'Payment settings updated successfully.');
    }
}