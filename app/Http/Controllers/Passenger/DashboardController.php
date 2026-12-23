<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $upcoming = $user->bookings()->upcoming()
            ->with('flight')
            ->orderBy('travel_date')
            ->get()
            ->sortBy(fn (Booking $booking) => $booking->departsAt())
            ->reject(fn (Booking $booking) => $booking->hasDeparted())
            ->values();

        return view('passenger.dashboard', [
            'stats' => [
                'upcoming' => $upcoming->count(),
                'total' => $user->bookings()->count(),
                'pending' => $user->bookings()->where('status', Booking::PENDING)->count(),
                'spent' => (int) $user->payments()->where('payments.status', Payment::PAID)->sum('amount'),
            ],
            'nextTrip' => $upcoming->first(),
            'upcoming' => $upcoming->slice(1, 4),
            'recentBookings' => $user->bookings()->with('flight')->latest()->limit(5)->get(),
            'cities' => config('flights.cities'),
            'maxPax' => config('flights.max_pax'),
            'defaults' => config('flights.defaults'),
        ]);
    }
}