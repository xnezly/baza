<?php

// app/Http/Controllers/AvailabilityController.php
namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Application;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AvailabilityController extends Controller
{
    /**
     * Страница выбора дат и номеров
     */
    public function index()
    {
        $rooms = Room::all();
        return view('availability.index', compact('rooms'));
    }

    /**
     * Проверка доступности номеров на даты
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        // Получаем все номера
        $rooms = Room::all();

        // Проверяем бронирования на выбранные даты
        $availableRooms = [];

        foreach ($rooms as $room) {
            // Проверяем пересечения с существующими бронированиями
            $hasConflict = Application::where('room_id', $room->id)
                ->where('status', '!=', 'cancelled')
                ->where(function($query) use ($checkIn, $checkOut) {
                    $query->where(function($q) use ($checkIn, $checkOut) {
                        // Бронирование начинается до выезда И заканчивается после заезда
                        $q->where('check_in', '<', $checkOut)
                            ->where('check_out', '>', $checkIn);
                    });
                })
                ->exists();

            if (!$hasConflict) {
                $availableRooms[] = [
                    'room' => $room,
                    'price' => $room->price,
                    'nights' => $checkIn->diffInDays($checkOut),
                    'total' => $room->price * $checkIn->diffInDays($checkOut),
                ];
            }
        }

        return response()->json([
            'available_rooms' => $availableRooms,
            'check_in' => $checkIn->format('d.m.Y'),
            'check_out' => $checkOut->format('d.m.Y'),
            'nights' => $checkIn->diffInDays($checkOut),
        ]);
    }

    /**
     * Быстрая проверка доступности (для календаря)
     */
    public function isRoomAvailable($roomId, $checkIn, $checkOut)
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);

        $hasConflict = Application::where('room_id', $roomId)
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);
            })
            ->exists();

        return response()->json([
            'available' => !$hasConflict,
        ]);
    }
}
