<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Service;
use App\Models\User;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        // Статистика
        $stats = [
            'confirmed' => Application::where('status', 'confirmed')->count(),
            'pending' => Application::where('status', 'pending')->count(),
            'cancelled' => Application::where('status', 'cancelled')->count(),
            'users' => User::count(),
            'services' => Service::count(),
            'rooms' => Room::count(),
        ];

        // Последние заявки
        $recentApplications = Application::with(['user', 'room'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentApplications'));
    }
}
