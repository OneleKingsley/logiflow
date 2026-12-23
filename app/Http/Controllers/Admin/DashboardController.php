<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'platform_admin', 403);

        $companiesCount = Schema::hasTable('companies')
            ? DB::table('companies')->count()
            : 0;

        $deliveriesCount = Schema::hasTable('deliveries')
            ? DB::table('deliveries')->count()
            : 0;

        $pendingRequestsCount = Schema::hasTable('company_requests')
            ? DB::table('company_requests')->where('status', 'pending')->count()
            : 0;

        $tenants = collect();
        if (Schema::hasTable('companies')) {
            $columns = Schema::getColumnListing('companies');
            $nameCol = collect(['name', 'company_name', 'business_name', 'title'])
                ->first(fn ($col) => in_array($col, $columns, true));

            $select = ['id'];
            if ($nameCol) {
                $select[] = DB::raw("`{$nameCol}` as name");
            }
            foreach (['email', 'phone', 'status'] as $col) {
                if (in_array($col, $columns, true)) {
                    $select[] = $col;
                }
            }

            $tenants = DB::table('companies')
                ->select($select)
                ->latest('id')
                ->limit(10)
                ->get();
        }

        return view('admin.dashboard', [
            'companiesCount' => $companiesCount,
            'deliveriesCount' => $deliveriesCount,
            'pendingRequestsCount' => $pendingRequestsCount,
            'tenants' => $tenants,
        ]);
    }
}