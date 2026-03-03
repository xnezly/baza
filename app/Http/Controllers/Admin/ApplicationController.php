<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Список всех заявок с фильтрацией
     */
    public function index(Request $request)
    {
        $query = Application::with(['user', 'room', 'services']); // ✅ services

        // Фильтр по статусу
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Фильтр по дате
        if ($request->filled('date_from')) {
            $query->where('check_in', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('check_in', '<=', $request->date_to);
        }

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%");
            });
        }

        $applications = $query->latest()->paginate(20)->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    /**
     * Показать детали заявки
     */
    public function show(Application $application)
    {
        $application->load(['room', 'services']);
        return view('admin.applications.show', compact('application'));
    }

    /**
     * Изменить статус заявки
     */
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', "Статус изменён на «{$application->status_label}»");
    }

    /**
     * Удалить заявку
     */
    public function destroy(Application $application)
    {
        $application->delete();
        return back()->with('success', 'Заявка удалена');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'application_service')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Подсчёт общей стоимости услуг
     */
    public function getServicesTotalAttribute()
    {
        if (!$this->services || $this->services->count() === 0) {
            return 0;
        }

        $total = 0;
        foreach ($this->services as $service) {
            $total += $service->price * $service->pivot->quantity;
        }
        return $total;
    }
}
