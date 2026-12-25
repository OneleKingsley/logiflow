<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $companiesCount = Schema::hasTable('companies') ? DB::table('companies')->count() : 0;
        $deliveriesCount = Schema::hasTable('deliveries') ? DB::table('deliveries')->count() : 0;
        $pendingRequestsCount = Schema::hasTable('company_requests')
                && Schema::hasColumn('company_requests', 'status')
                ? DB::table('company_requests')->where('status', 'pending')->count()
                : 0;

        $tenants = $this->fetchCompanies(10);

        return view('admin.dashboard', compact(
            'companiesCount',
            'deliveriesCount',
            'pendingRequestsCount',
            'tenants'
        ));
    }

    public function companies(): View
    {
        return view('admin.companies', ['companies' => $this->fetchCompanies(100)]);
    }

    public function requests(): View
    {
        $requests = Schema::hasTable('company_requests')
            ? DB::table('company_requests')->latest('id')->get()
            : collect();

        return view('admin.requests', compact('requests'));
    }

    public function plans(): View
    {
        $plans = \App\Models\Plan::latest('id')->get();

        return view('admin.plans', compact('plans'));
    }

    public function approveRequest(Request $request, int|string $requestId): RedirectResponse
    {
        abort_unless(Schema::hasTable('company_requests'), 404);

        $tempPassword = null;

        DB::transaction(function () use ($request, $requestId, &$tempPassword) {
            $req = DB::table('company_requests')->where('id', $requestId)->lockForUpdate()->first();
            abort_if(! $req || ! Schema::hasColumn('company_requests', 'status'), 404);

            if ($req->status === 'approved') {
                return;
            }

            $companyId = null;
            if (Schema::hasTable('companies')) {
                $companyCols = Schema::getColumnListing('companies');
                $payload = [];
                foreach (['business_name' => 'business_name', 'name' => 'business_name', 'email' => 'email', 'phone' => 'phone', 'status' => null] as $col => $src) {
                    if (in_array($col, $companyCols, true)) {
                        $payload[$col] = $col === 'status' ? 'active' : ($req->{$src} ?? '');
                    }
                }
                if (in_array('created_at', $companyCols, true)) {
                    $payload['created_at'] = now();
                    $payload['updated_at'] = now();
                }
                $companyId = DB::table('companies')->insertGetId($payload);
            }

            if (Schema::hasTable('users') && ! empty($req->email)) {
                $existingUser = DB::table('users')->where('email', $req->email)->first();
                if (! $existingUser) {
                    $tempPassword = Str::random(12);
                    $userCols = Schema::getColumnListing('users');
                    $userPayload = [
                        'email' => $req->email,
                        'password' => Hash::make($tempPassword),
                        'role' => 'company_owner',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    if (in_array('full_name', $userCols, true)) {
                        $userPayload['full_name'] = $req->contact_name ?? $req->business_name ?? 'Company Owner';
                    }
                    if (in_array('name', $userCols, true)) {
                        $userPayload['name'] = $req->contact_name ?? $req->business_name ?? 'Company Owner';
                    }
                    if ($companyId && in_array('company_id', $userCols, true)) {
                        $userPayload['company_id'] = $companyId;
                    }
                    if ($companyId && in_array('tenant_id', $userCols, true)) {
                        $userPayload['tenant_id'] = $companyId;
                    }
                    DB::table('users')->insert($userPayload);
                }
            }

            DB::table('company_requests')->where('id', $requestId)->update([
                'status' => 'approved',
                'reviewed_by' => $request->user()?->email ?? 'platform_admin',
                'updated_at' => now(),
            ]);

            $this->logAudit($request, 'company_request.approve', "request #{$requestId}");
        });

        $msg = $tempPassword
            ? "Request approved and owner provisioned. Temporary password: {$tempPassword}"
            : 'Request approved and tenant provisioned.';

        return back()->with('success', $msg);
    }

    public function rejectRequest(Request $request, int|string $requestId): RedirectResponse
    {
        abort_unless(Schema::hasTable('company_requests'), 404);

        DB::table('company_requests')->where('id', $requestId)->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()?->email ?? 'platform_admin',
            'updated_at' => now(),
        ]);

        $this->logAudit($request, 'company_request.reject', "request #{$requestId}");

        return back()->with('success', 'Request rejected.');
    }

    public function plans(): View
    {
        $plans = Schema::hasTable('plans') ? DB::table('plans')->orderBy('id')->get() : collect();

        return view('admin.plans', compact('plans'));
    }

    public function storePlan(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('plans'), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::table('plans')->insert([
            'name' => $data['name'],
            'price' => $data['price'],
            'active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->logAudit($request, 'plan.create', "plan {$data['name']}");

        return back()->with('success', 'Plan created.');
    }

    public function togglePlan(Request $request, int|string $planId): RedirectResponse
    {
        abort_unless(Schema::hasTable('plans'), 404);

        $plan = \App\Models\Plan::findOrFail($planId);
        $plan->active = ! ($plan->active ?? false);
        $plan->save();

        $this->logAudit($request, 'plan.toggle', "plan #{$planId}");

        return back()->with('success', 'Plan status updated.');
    }

    public function updatePlan(Request $request, int|string $planId): RedirectResponse
    {
        abort_unless(Schema::hasTable('plans'), 404);

        $plan = \App\Models\Plan::findOrFail($planId);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $plan->name = $validated['name'];
        $plan->price = $validated['price'];
        $plan->save();

        $this->logAudit($request, 'plan.update', "plan #{$plan->id}");

        return back()->with('success', 'Plan updated.');
    }

    public function notifications(): View
    {
        $notifications = Schema::hasTable('notifications')
            ? DB::table('notifications')->latest('id')->limit(100)->get()
            : collect();

        return view('admin.notifications', compact('notifications'));
    }

    public function audit(): View
    {
        $logs = Schema::hasTable('audit_logs')
            ? DB::table('audit_logs')->latest('id')->limit(100)->get()
            : collect();

        return view('admin.audit', compact('logs'));
    }

    private function fetchCompanies(int $limit)
    {
        if (! Schema::hasTable('companies')) {
            return collect();
        }

        $columns = Schema::getColumnListing('companies');
        $nameCol = collect(['business_name', 'name', 'company_name', 'title'])
            ->first(fn ($col) => in_array($col, $columns, true));

        $select = ['id'];
        if ($nameCol) {
            $select[] = DB::raw("`{$nameCol}` as business_name");
        }
        foreach (['legal_name', 'sender_id', 'email', 'phone', 'status'] as $col) {
            if (in_array($col, $columns, true)) {
                $select[] = $col;
            }
        }

        return DB::table('companies')->select($select)->latest('id')->limit($limit)->get();
    }

    private function logAudit(Request $request, string $action, string $resource): void
    {
        if (! Schema::hasTable('audit_logs')) {
            return;
        }

        $user = $request->user();
        DB::table('audit_logs')->insert([
            'action' => $action,
            'resource' => $resource,
            'actor' => $user?->full_name ?? $user?->name ?? $user?->email ?? 'Admin',
            'actor_role' => $user?->role ?? 'platform_admin',
            'at' => now(),
        ]);
    }
}