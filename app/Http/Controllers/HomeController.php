<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $plans = Plan::query()
            ->where('active', true)
            ->orderBy('price')
            ->get();

        return view('public.index', compact('plans'));
    }
}