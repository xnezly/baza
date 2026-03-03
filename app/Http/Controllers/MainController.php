<?php

namespace App\Http\Controllers;


use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('index', [
            'rooms'=> $rooms
        ]);
    }

    public function about()
    {
        return view('about');
    }

    public function rooms()
    {
        $rooms = Room::all();
        return view('rooms', [
            'rooms'=> $rooms
        ]);
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function roomShow(Room $room)
    {
        return view('rooms.show', [
            'room' => $room
        ] );
    }

}
