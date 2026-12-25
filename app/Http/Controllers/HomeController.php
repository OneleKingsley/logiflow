<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user?->role === 'platform_admin') {
            return redirect()->route('admin.dashboard');
        }

        $plans = collect();

        if (Schema::hasTable('plans')) {
            $query = DB::table('plans');

            if (Schema::hasColumn('plans', 'active')) {
                $query->where('active', true);
            } elseif (Schema::hasColumn('plans', 'is_active')) {
                $query->where('is_active', true);
            }

            if (Schema::hasColumn('plans', 'sort_order')) {
                $query->orderBy('sort_order');
            } elseif (Schema::hasColumn('plans', 'price')) {
                $query->orderBy('price');
            } else {
                $query->orderBy('id');
            }

            $plans = $query->get();
        }

        return view('public.index', [
            'plans' => $plans,
        ]);
    }
}