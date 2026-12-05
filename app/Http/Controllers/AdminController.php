<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminController extends Controller
{
    // Конструктор с middleware удалён — теперь это делает маршрутизатор

    public function index()
    {
        $bookings = Booking::with(['user', 'room'])->latest()->get();
        return view('admin', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:Мероприятие назначено,Мероприятие завершено',
        ]);

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки обновлён.');
    }
}
