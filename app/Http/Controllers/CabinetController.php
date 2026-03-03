<?php
namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CabinetController extends Controller
{
    public function index()
    {
        $applications = Application::where('user_id', Auth::id())
            ->with(['room', 'services']) // ✅ Обязательно загружаем services
            ->latest()
            ->paginate(10);

        return view('cabinet.index', compact('applications'));
    }

    public function cancel(Application $application)
    {
        if ($application->user_id !== Auth::id()) {
            abort(403);
        }

        if ($application->status === 'confirmed') {
            return back()->with('error', 'Невозможно отменить подтверждённое бронирование');
        }

        $application->update(['status' => 'cancelled']);
        return back()->with('success', 'Бронирование отменено');
    }
}
