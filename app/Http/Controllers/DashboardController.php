<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Workshop;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'workshops' => Workshop::count(),
            'categories' => Category::count(),
            'participants' => Participant::count(),
            'registrations' => Registration::count(),
        ];

        $recentRegistrations = Registration::with(['participant', 'workshops'])
            ->latest()
            ->take(5)
            ->get();

        $categories = Category::withCount('workshops')
            ->orderByDesc('workshops_count')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'stats',
            'recentRegistrations',
            'categories'
        ));
    }
}