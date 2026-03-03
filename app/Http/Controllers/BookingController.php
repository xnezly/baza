<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Room;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Room $room)
    {
        // Получаем активные услуги
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('booking.create', compact('room', 'services'));
    }

    public function store(Request $request, Room $room)
    {

        // Для отладки — удалите после проверки
        \Log::info('Booking request:', [
            'services' => $request->input('services'),
            'service_quantity' => $request->input('service_quantity'),
        ]);
        $request->validate([
            'name' => 'required|min:2|max:255',
            'age' => 'required|integer|min:1|max:150',
            'number' => 'required|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
            'count' => 'required|integer|min:1|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'comment' => 'nullable|string|max:1000',
            'services' => 'nullable|array',
            'services.*' => 'nullable|integer|exists:services,id',
            'service_quantity' => 'nullable|array',
            'service_quantity.*' => 'nullable|integer|min:1|max:10',
        ]);

        // Создаём заявку
        $application = Application::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'name' => $request->name,
            'age' => $request->age,
            'number' => preg_replace('/\D+/', '', $request->number),
            'count' => $request->count,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'comment' => $request->comment,
            'status' => 'pending',
        ]);

        //  ПРИВЯЗКА УСЛУГ (исправление)
        if ($request->has('services') && is_array($request->services)) {
            $servicesToAttach = [];

            foreach ($request->services as $serviceId) {
                // Получаем количество для этой услуги (по умолчанию 1)
                $quantity = $request->input('service_quantity.' . $serviceId, 1);

                // Формируем данные для pivot-таблицы
                $servicesToAttach[$serviceId] = ['quantity' => (int) $quantity];
            }

            // Сохраняем связи
            $application->services()->sync($servicesToAttach);
        }

        return redirect()->route('cabinet')->with('success', 'Заявка на бронирование успешно создана!');
    }
}
