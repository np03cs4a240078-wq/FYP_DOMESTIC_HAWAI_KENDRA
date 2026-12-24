@extends('passenger.layouts.app')

@section('title', 'Modify booking '.$booking->reference)

@section('content')
    <form method="POST" action="{{ route('bookings.update', $booking) }}" class="max-w-3xl bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-5">
        @csrf
        @method('PUT')

        <div class="border border-slate-200 rounded-2xl p-5">
            @include('passenger.partials.flight-summary', ['flight' => $booking->flight, 'travelDate' => $booking->travel_date])
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="travel_date" class="block text-xs font-bold text-slate-500 uppercase mb-1">Travel date</label>
                <input id="travel_date" name="travel_date" type="date" required min="{{ now()->toDateString() }}"
                       value="{{ old('travel_date', $booking->travel_date->toDateString()) }}"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="passengers" class="block text-xs font-bold text-slate-500 uppercase mb-1">Passengers</label>
                @if ($booking->isPending())
                    <select id="passengers" name="passengers"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                        @for ($i = 1; $i <= $maxPax; $i++)
                            <option value="{{ $i }}" @selected((int) old('passengers', $booking->passengers) === $i)>{{ $i }}</option>
                        @endfor
                    </select>
                    <p class="text-xs text-slate-500 mt-1">NPR {{ number_format($booking->flight->base_fare_npr) }} per passenger.</p>
                @else
                    <div class="w-full border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-500">{{ $booking->passengers }}</div>
                    <p class="text-xs text-slate-500 mt-1">Already paid, so the number of passengers can't change. Cancel and book again instead.</p>
                @endif
            </div>
            <div>
                <label for="contact_name" class="block text-xs font-bold text-slate-500 uppercase mb-1">Contact name</label>
                <input id="contact_name" name="contact_name" type="text" required value="{{ old('contact_name', $booking->contact_name) }}"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="contact_phone" class="block text-xs font-bold text-slate-500 uppercase mb-1">Contact phone</label>
                <input id="contact_phone" name="contact_phone" type="tel" required value="{{ old('contact_phone', $booking->contact_phone) }}"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
        </div>

        <div class="flex items-center justify-between gap-3 pt-2 border-t border-slate-100">
            <a href="{{ route('bookings.show', $booking) }}" class="text-sm font-semibold text-slate-600 hover:text-red-600">Cancel</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-red-600 hover:bg-red-700 text-white transition shadow">
                Save changes
            </button>
        </div>
    </form>
@endsection
