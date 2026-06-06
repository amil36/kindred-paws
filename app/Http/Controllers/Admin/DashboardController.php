<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_animals'    => Animal::count(),
            'available'        => Animal::available()->count(),
            'pending_apps'     => AdoptionApplication::pending()->count(),
            'adopted_total'    => AdoptionApplication::approved()->count(),
        ];

        // Monthly adoption data (last 6 months)
        $monthlyData = AdoptionApplication::approved()
            ->selectRaw('MONTH(reviewed_at) as month, COUNT(*) as total')
            ->where('reviewed_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $recentApplications = AdoptionApplication::with(['animal', 'animal.images'])
            ->latest()
            ->limit(5)
            ->get();

        $recentAnimals = Animal::with('images')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthlyData', 'recentApplications', 'recentAnimals'));
    }
}
