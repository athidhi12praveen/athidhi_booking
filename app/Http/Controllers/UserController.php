<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;


class UserController extends Controller
{
    

    public function index()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    if ($user->usertype === 'user') {
        $totalEvents = Event::count();

        $totalBookings = Booking::where('user_id', $user->id)->count();

        return view('dashboard', compact('totalEvents', 'totalBookings'));
    }

    if ($user->usertype === 'admin') {
        $totalUsers = User::where('usertype', '!=', 'admin')->count();
        $totalEvents = Event::count();
        $totalBookings = Booking::count();

        $users = User::where('usertype', '!=', 'admin')
                     ->orderBy('created_at', 'desc')
                     ->get();

        return view('admin.dashboard', compact(
            'users',
            'totalUsers',
            'totalEvents',
            'totalBookings'
        ));
    }

    abort(403, 'Unauthorized access.');
}


}
