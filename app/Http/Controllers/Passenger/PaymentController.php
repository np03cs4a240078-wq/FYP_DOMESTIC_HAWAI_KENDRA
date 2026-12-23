<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Demo payments: no real payment gateway is called and no money is taken.
 */
class PaymentController extends Controller
{
    public function __construct(private readonly BookingService $bookings)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('passenger.payments.index', [
            'payments' => $user->payments()
                ->with('booking.flight')
                ->latest('payments.created_at')
                ->paginate(10),
            'totals' => [
                'paid' => (int) $user->payments()->where('payments.status', Payment::PAID)->sum('amount'),
                'refunded' => (int) $user->payments()->where('payments.status', Payment::REFUNDED)->sum('amount'),
            ],
        ]);
    }

    public function create(Request $request, Booking $booking): View|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if (! $booking->canBePaid()) {
            return redirect()->route('bookings.show', $booking)
                ->withErrors(['booking' => 'This booking does not need a payment.']);
        }

        return view('passenger.payments.create', [
            'booking' => $booking->load('flight'),
            'methods' => Payment::METHODS,
            'cities' => config('flights.cities'),
        ]);
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        $data = $request->validate([
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
        ]);

        $payment = $this->bookings->pay($booking, $data['method']);

        return redirect()->route('bookings.show', $booking)
            ->with('status', "Payment of NPR ".number_format($payment->amount)." received. Booking {$booking->reference} is confirmed.");
    }
}