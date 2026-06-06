<?php

namespace App\Http\Controllers;

use App\Models\Cubicle;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    /**
     * Display admin overview.
     */
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'students_count' => User::where('role', 'student')->count(),
            'admins_count' => User::where('role', 'admin')->count(),
            'cubicles_count' => Cubicle::count(),
            'reservations_count' => Reservation::count(),
            'active_reservations_count' => Reservation::where('status', 'activa')->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
