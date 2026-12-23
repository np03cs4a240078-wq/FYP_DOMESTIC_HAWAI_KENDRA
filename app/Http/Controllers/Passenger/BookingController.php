<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use App\Http\Requests\Passenger\BookingRequest;
use App\Models\Booking;
use App\Models\Flight;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The passenger's own bookings: book a flight, view, modify and cancel.
 */
class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookings)
    {
    }

    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'all');

        $bookings = $request->user()->bookings()
            ->with('flight')
            ->when($tab === 'upcoming', fn ($query) => $query->upcoming())
            ->when($tab === 'past', fn ($query) => $query->past())
            ->when($tab === 'cancelled', fn ($query) => $query->where('status', Booking::CANCELLED))
            ->orderByDesc('travel_date')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('passenger.bookings.index', [
            'bookings' => $bookings,
            'tab' => $tab,
            'cities' => config('flights.cities'),
        ]);
    }

    /** Booking form for one flight, opened from the search results. */
    public function create(Request $request): View|RedirectResponse
    {
        $flight = Flight::find($request->query('flight'));

        if (! $flight) {
            return redirect()->route('flights.index')->withErrors(['flight' => 'Choose a flight to book first.']);
        }

        $date = (string) $request->query('date', now()->toDateString());
        $pax = (int) $request->query('pax', 1);

        return view('passenger.bookings.create', [
            'flight' => $flight,
            'date' => $date < now()->toDateString() ? now()->toDateString() : $date,
            'pax' => min(max($pax, 1), (int) config('flights.max_pax')),
            'maxPax' => config('flights.max_pax'),
            'cities' => config('flights.cities'),
            'user' => $request->user(),
        ]);
    }

    public function store(BookingRequest $request): RedirectResponse
    {
        $booking = $this->bookings->book(
            $request->user(),
            Flight::findOrFail($request->validated('flight_id')),
            $request->validated(),
        );

        return redirect()->route('payments.create', $booking)
            ->with('status', "Booking {$booking->reference} created. Pay now to confirm your seats.");
    }

    public function show(Request $request, Booking $booking): View
    {
        $this->authorizeOwner($request, $booking);

        return view('passenger.bookings.show', [
            'booking' => $booking->load('flight', 'payments'),
            'cities' => config('flights.cities'),
        ]);
    }

    public function edit(Request $request, Booking $booking): View|RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        if (! $booking->canBeChanged()) {
            return redirect()->route('bookings.show', $booking)
                ->withErrors(['booking' => 'This booking can no longer be changed.']);
        }

        return view('passenger.bookings.edit', [
            'booking' => $booking->load('flight'),
            'maxPax' => config('flights.max_pax'),
            'cities' => config('flights.cities'),
        ]);
    }

    public function update(BookingRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        $this->bookings->modify($booking, $request->validated());

        return redirect()->route('bookings.show', $booking)
            ->with('status', "Booking {$booking->reference} updated.");
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        $wasPaid = ! $booking->isPending();
        $this->bookings->cancel($booking);

        return redirect()->route('bookings.show', $booking)
            ->with('status', "Booking {$booking->reference} cancelled.".($wasPaid ? ' Your payment has been refunded.' : ''));
    }

    /** Passengers can only see their own bookings. */
    private function authorizeOwner(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 404);
    }
}