<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'total_revenue' => 'Rp 125,000,000'
        ];

        return view('dashboard.index', compact('stats'));
    }
}
