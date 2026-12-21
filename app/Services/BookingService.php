<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Book, pay for, modify and cancel bookings.
 * Seats are taken from the flight when a booking is made and given back when it is cancelled.
 */
class BookingService
{
    /**
     * @param  array{travel_date: string, passengers: int, contact_name: string, contact_phone: string}  $data
     */
    public function book(User $user, Flight $flight, array $data): Booking
    {
        return DB::transaction(function () use ($user, $flight, $data) {
            $flight = Flight::lockForUpdate()->findOrFail($flight->id);
            $passengers = (int) $data['passengers'];

            $this->ensureSeats($flight, $passengers);
            $this->ensureNotDeparted($flight, $data['travel_date']);

            $flight->decrement('seats_available', $passengers);

            return $user->bookings()->create([
                'reference' => Booking::newReference(),
                'flight_id' => $flight->id,
                'travel_date' => $data['travel_date'],
                'passengers' => $passengers,
                'contact_name' => $data['contact_name'],
                'contact_phone' => $data['contact_phone'],
                'total_amount' => $flight->fareFor($passengers),
                'status' => Booking::PENDING,
            ]);
        });
    }

    /** Records a (demo) payment and confirms the booking. */
    public function pay(Booking $booking, string $method): Payment
    {
        return DB::transaction(function () use ($booking, $method) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            if (! $booking->canBePaid()) {
                throw ValidationException::withMessages(['booking' => 'This booking cannot be paid for.']);
            }

            $payment = $booking->payments()->create([
                'method' => $method,
                'amount' => $booking->total_amount,
                'status' => Payment::PAID,
                'transaction_id' => Payment::newTransactionId(),
                'paid_at' => now(),
            ]);

            $booking->update(['status' => Booking::CONFIRMED]);

            return $payment;
        });
    }

    /**
     * Change the travel date and contact details. The number of passengers
     * can only change before payment, because it changes the amount to pay.
     *
     * @param  array{travel_date: string, passengers?: int, contact_name: string, contact_phone: string}  $data
     */
    public function modify(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            $flight = Flight::lockForUpdate()->findOrFail($booking->flight_id);

            if (! $booking->canBeChanged()) {
                throw ValidationException::withMessages(['booking' => 'This booking can no longer be changed.']);
            }

            $this->ensureNotDeparted($flight, $data['travel_date']);

            $passengers = $booking->passengers;

            if ($booking->isPending() && isset($data['passengers'])) {
                $passengers = (int) $data['passengers'];
                $extra = $passengers - $booking->passengers;

                if ($extra > 0) {
                    $this->ensureSeats($flight, $extra);
                    $flight->decrement('seats_available', $extra);
                } elseif ($extra < 0) {
                    $flight->increment('seats_available', -$extra);
                }
            }

            $booking->update([
                'travel_date' => $data['travel_date'],
                'passengers' => $passengers,
                'contact_name' => $data['contact_name'],
                'contact_phone' => $data['contact_phone'],
                'total_amount' => $booking->isPending() ? $flight->fareFor($passengers) : $booking->total_amount,
            ]);

            return $booking;
        });
    }

    /** Cancels the booking, gives the seats back and refunds any payment. */
    public function cancel(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            if (! $booking->canBeChanged()) {
                throw ValidationException::withMessages(['booking' => 'This booking can no longer be cancelled.']);
            }

            Flight::whereKey($booking->flight_id)->increment('seats_available', $booking->passengers);

            $booking->payments()->where('status', Payment::PAID)->update([
                'status' => Payment::REFUNDED,
                'refunded_at' => now(),
            ]);

            $booking->update(['status' => Booking::CANCELLED, 'cancelled_at' => now()]);

            return $booking;
        });
    }

    private function ensureSeats(Flight $flight, int $needed): void
    {
        if ($needed > $flight->seats_available) {
            throw ValidationException::withMessages([
                'passengers' => $flight->seats_available === 0
                    ? 'This flight is full.'
                    : "Only {$flight->seats_available} seats are left on this flight.",
            ]);
        }
    }

    private function ensureNotDeparted(Flight $flight, string $date): void
    {
        $departure = Carbon::parse($date)->setTimeFromTimeString($flight->departure_time);

        if ($departure->isPast()) {
            throw ValidationException::withMessages([
                'travel_date' => 'This flight has already left on that date. Choose a later date.',
            ]);
        }
    }
}