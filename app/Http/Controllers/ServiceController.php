<?php

// app/Http/Controllers/ServiceController.php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // ==================== ПУБЛИЧНАЯ ЧАСТЬ ====================

    // Список услуг (для страницы rooms)
    public function index()
    {
        $services = Service::active()->get();
        return view('services.index', compact('services'));
    }

    // ==================== АДМИНКА ====================

    // Список всех услуг
    public function adminIndex()
    {
        $services = Service::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function order(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|in:10:00,12:00,14:00,16:00,18:00,20:00',
            'comment' => 'nullable|string|max:1000',
        ], [
            'service_id.required' => 'Выберите услугу',
            'date.required' => 'Выберите дату',
            'date.after_or_equal' => 'Дата должна быть сегодня или позже',
            'time.required' => 'Выберите время',
        ]);

        $service = \App\Models\Service::findOrFail($request->service_id);

        // Создаём заявку (используем таблицу applications)
        \App\Models\Application::create([
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,
            'age' => 0,
            'number' => auth()->user()->phone ?? '',
            'count' => 1,
            'check_in' => $request->date . ' ' . $request->time,
            'check_out' => null,
            'comment' => "Услуга: {$service->name}. " . ($request->comment ?? ''),
            'status' => 'pending',
            'room_id' => null,
        ]);

        return redirect()->route('cabinet')->with('success', "Заявка на «{$service->name}» успешно создана!");
    }

    // Форма создания
    public function adminCreate()
    {
        return view('admin.services.create');
    }

    // Сохранение новой услуги
    public function adminStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ], [
            'name.required' => 'Введите название услуги',
            'price.required' => 'Введите цену',
            'price.numeric' => 'Цена должна быть числом',
            'photo.image' => 'Загрузите изображение (JPEG, PNG, JPG, GIF)',
            'photo.max' => 'Размер фото не должен превышать 2MB',
        ]);

        $data = $request->only(['name', 'description', 'price', 'is_active', 'sort_order']);

        // Загрузка фото
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('services', 'public');
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Услуга успешно добавлена');
    }

    // Форма редактирования
    public function adminEdit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    // Обновление услуги
    public function adminUpdate(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $data = $request->only(['name', 'description', 'price', 'is_active', 'sort_order']);

        // Загрузка нового фото (удаляем старое)
        if ($request->hasFile('photo')) {
            if ($service->photo) {
                Storage::disk('public')->delete($service->photo);
            }
            $data['photo'] = $request->file('photo')->store('services', 'public');
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Услуга обновлена');
    }

    // Удаление услуги
    public function adminDestroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Услуга удалена');
    }

    // Включение/выключение услуги
    public function adminToggleStatus(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        return back()->with('success', 'Статус изменён');
    }
}
