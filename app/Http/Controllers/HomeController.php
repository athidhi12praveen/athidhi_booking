<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use App\Models\Event;
use App\Models\Booking;



class HomeController extends Controller
{
    public function index(){
        $events=event::all();
        return view('home.userpage',compact('events'));
    }

   public function book_now(Request $request, $id)
{
    if (Auth::id()) {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/')->with('error', 'Admins cannot book tickets.');
        }

        $event = Event::find($id);

        if ($request->number_of_tickets > $event->available_seats) {
            return redirect()->back()->with('error', 'Not enough seats available.');
        }

        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->event_id = $event->id;
        $booking->number_of_tickets = $request->number_of_tickets;
        $booking->total_price = $event->ticket_price * $request->number_of_tickets;
        $booking->booking_reference = 'BK' . strtoupper(uniqid());

        $booking->save();

        $event->available_seats -= $request->number_of_tickets;
        $event->save();

        session(['booking_id' => $booking->id]);

        return redirect()->route('booking.confirmation');
    } else {
        return redirect('login');
    }
}


public function bookingConfirmation()
{
    $user = Auth::user();

    $bookings = Booking::with('event')
        ->where('user_id', $user->id)
        ->orderBy('created_at', 'desc') 
        ->get();

    return view('home.booking_confirmation', compact('bookings'));
}

}
