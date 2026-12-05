<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(){
        $rooms = Room::all();
        return view('booking', compact('rooms'));
    }
    public function store(Request $request){
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'event_date' => 'required|date|after:now',
            'payment_method' => 'required|in:card,cash,invoice',
        ]);
        Booking::create([
            'room_id' => $request->room_id,
            'user_id' => auth()->id(),
            'event_date' => $request->event_date,
            'payment_method' => $request->payment_method,
            'status' => 'Новая',
        ]);
        return redirect()->route('dashboard')->with('success', 'Заявка успешно отправлена на согласование');
    }
}
