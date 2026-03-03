<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Список всех номеров
     */
    public function index()
    {
        $rooms = Room::latest()->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Форма создания номера
     */
    public function create()
    {
        return view('admin.rooms.create');
    }

    /**
     * Сохранение нового номера
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'nullable|array',
        ]);

        $data = $request->only(['name', 'description', 'price']);

        // Сохраняем удобства как JSON
        if ($request->has('amenities') && is_array($request->amenities)) {
            $data['amenities'] = json_encode($request->amenities);
        } else {
            $data['amenities'] = null;
        }

        // Загрузка фото
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Номер успешно добавлен');
    }

    /**
     * Просмотр номера
     */
    public function show(Room $room)
    {
        return view('admin.rooms.show', compact('room'));
    }

    /**
     * Форма редактирования номера
     */
    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    /**
     * Обновление номера
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'amenities' => 'nullable|array',
        ]);

        $data = $request->only(['name', 'description', 'price']);

        // Сохраняем удобства
        if ($request->has('amenities') && is_array($request->amenities)) {
            $data['amenities'] = json_encode($request->amenities);
        } else {
            $data['amenities'] = null;
        }

        // Загрузка нового фото
        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }
            $data['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Номер обновлён');
    }

    /**
     * Удаление номера
     */
    public function destroy(Room $room)
    {
        if ($room->photo) {
            Storage::disk('public')->delete($room->photo);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Номер удалён');
    }
}
