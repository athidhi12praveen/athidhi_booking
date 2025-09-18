<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\Booking;

class AdminController extends Controller
{
    public function view_event(){
        return view('admin.event');
    }
public function add_event(Request $request){
    $event=new event;
    $event->name=$request->name;
        $event->venue=$request->venue;
    $event->event_date=$request->event_date;
    $event->total_seats=$request->total_seats;
    $event->available_seats=$request->available_seats;
    $event->ticket_price=$request->ticket_price;
$event->save();
        return redirect()->back()->with('message','Event added Successfully');
    }

    public function show_event(){
        $events=event::all();
        return view('admin.show_event',compact('events'));
    }

    public function delete_event($id){
        $event=event::find($id);
        $event->delete();
        return redirect()->back()->with('message','Event deleted Successfully');
    }

    public function update_event($id){
        $events=event::find($id);
        return view('admin.update_event',compact('events'));
    }

    public function update_events(Request $request,$id){
        $events=event::find($id);
        $events->name=$request->name;
        $events->venue=$request->venue;
    $events->event_date=$request->event_date;
    $events->total_seats=$request->total_seats;
    $events->available_seats=$request->available_seats;
    $events->ticket_price=$request->ticket_price;
    $events->save();
        return redirect()->back()->with('message','Event updated Successfully');
    }

    public function allBookings()
    {
        $bookings = Booking::with(['user', 'event'])->orderBy('created_at', 'desc')->get();

        return view('admin.bookings', compact('bookings'));
    }
   
}
