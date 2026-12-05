<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $bookings = Booking::where('user_id', auth()->id())->with('room')->latest()->get();
        $reviews = Review::where('user_id', auth()->id())->latest()->get();
        return view('dashboard', compact('bookings', 'reviews'));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:1000',
        ]);
        Review::create([
            'user_id' => auth()->id(),
            'text' => $request->text,
        ]);
        return back()->with('success','тзыв успешно добавлен');
    }
}
