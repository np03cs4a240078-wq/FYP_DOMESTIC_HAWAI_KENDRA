@extends('passenger.layouts.app')

@section('title', 'Pay for booking '.$booking->reference)

@section('content')
    @php
        $icons = ['esewa' => 'fa-wallet', 'khalti' => 'fa-mobile-screen', 'connectips' => 'fa-building-columns', 'card' => 'fa-credit-card'];
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('payments.store', $booking) }}" class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-5">
            @csrf

            <div>
                <h2 class="font-bold text-slate-900 mb-1"><i class="fa-solid fa-credit-card text-red-600 mr-1"></i> Choose how to pay</h2>
                <p class="text-xs text-slate-500">Demo payment for the project: no real payment gateway is contacted and no money is taken.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($methods as $key => $label)
                    <label class="flex items-center gap-3 border border-slate-200 rounded-xl px-4 py-3 cursor-pointer hover:border-red-400 has-[:checked]:border-red-600 has-[:checked]:bg-red-50 transition">
                        <input type="radio" name="method" value="{{ $key }}" class="accent-red-600" @checked(old('method', 'esewa') === $key) />
                        <i class="fa-solid {{ $icons[$key] ?? 'fa-money-bill' }} text-red-600 w-5 text-center"></i>
                        <span class="text-sm font-semibold text-slate-800">{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                <a href="{{ route('bookings.show', $booking) }}" class="text-sm font-semibold text-slate-600 hover:text-red-600">Pay later</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-red-600 hover:bg-red-700 text-white transition shadow">
                    <i class="fa-solid fa-lock mr-1"></i> Pay NPR {{ number_format($booking->total_amount) }}
                </button>
            </div>
        </form>

        <aside class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm h-fit space-y-4">
            <h2 class="font-bold text-slate-900"><i class="fa-solid fa-ticket text-red-600 mr-1"></i> Booking {{ $booking->reference }}</h2>
            @include('passenger.partials.flight-summary', ['flight' => $booking->flight, 'travelDate' => $booking->travel_date])
            <dl class="text-sm space-y-2 pt-4 border-t border-slate-100">
                <div class="flex justify-between"><dt class="text-slate-500">Passengers</dt><dd class="font-semibold">{{ $booking->passengers }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Fare per passenger</dt><dd class="font-semibold">NPR {{ number_format($booking->flight->base_fare_npr) }}</dd></div>
            </dl>
            <div class="pt-4 border-t border-slate-100 flex justify-between items-baseline">
                <span class="text-sm font-semibold text-slate-700">Total</span>
                <span class="text-2xl font-extrabold text-red-600">NPR {{ number_format($booking->total_amount) }}</span>
            </div>
        </aside>
    </div>
@endsection
