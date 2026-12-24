@extends('passenger.layouts.app')

@section('title', 'Book a flight')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('bookings.store') }}" class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-5">
            @csrf
            <input type="hidden" name="flight_id" value="{{ $flight->id }}" />

            <div>
                <h2 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-plane text-red-600 mr-1"></i> Selected flight</h2>
                <div class="border border-slate-200 rounded-2xl p-5">
                    @include('passenger.partials.flight-summary', ['flight' => $flight])
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="travel_date" class="block text-xs font-bold text-slate-500 uppercase mb-1">Travel date</label>
                    <input id="travel_date" name="travel_date" type="date" required min="{{ now()->toDateString() }}"
                           value="{{ old('travel_date', $date) }}"
                           class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500" />
                </div>
                <div>
                    <label for="passengers" class="block text-xs font-bold text-slate-500 uppercase mb-1">Passengers</label>
                    <select id="passengers" name="passengers" onchange="updateTotal()"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                        @for ($i = 1; $i <= $maxPax; $i++)
                            <option value="{{ $i }}" @selected((int) old('passengers', $pax) === $i)>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="contact_name" class="block text-xs font-bold text-slate-500 uppercase mb-1">Contact name</label>
                    <input id="contact_name" name="contact_name" type="text" required value="{{ old('contact_name', $user->name) }}"
                           class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
                </div>
                <div>
                    <label for="contact_phone" class="block text-xs font-bold text-slate-500 uppercase mb-1">Contact phone</label>
                    <input id="contact_phone" name="contact_phone" type="tel" required placeholder="98XXXXXXXX" value="{{ old('contact_phone', $user->phone) }}"
                           class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                <a href="{{ url()->previous() }}" class="text-sm font-semibold text-slate-600 hover:text-red-600">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Back
                </a>
                <button type="submit" @disabled($flight->seats_available === 0)
                        class="px-5 py-2.5 rounded-xl text-sm font-bold bg-red-600 hover:bg-red-700 disabled:bg-slate-300 text-white transition shadow">
                    Continue to payment <i class="fa-solid fa-arrow-right ml-1"></i>
                </button>
            </div>
        </form>

        {{-- Fare summary --}}
        <aside class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-receipt text-red-600 mr-1"></i> Fare summary</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between"><dt class="text-slate-500">Fare per passenger</dt><dd class="font-semibold">NPR {{ number_format($flight->base_fare_npr) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Passengers</dt><dd class="font-semibold" id="pax-count">{{ old('passengers', $pax) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Seats left</dt><dd class="font-semibold">{{ $flight->seats_available }}</dd></div>
            </dl>
            <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between items-baseline">
                <span class="text-sm font-semibold text-slate-700">Total</span>
                <span class="text-2xl font-extrabold text-red-600" id="fare-total">NPR {{ number_format($flight->fareFor((int) old('passengers', $pax))) }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-3">Your seats are held when you continue. You can pay now or later from My bookings.</p>
        </aside>
    </div>

    <script>
        function updateTotal() {
            const pax = parseInt(document.getElementById('passengers').value, 10);
            document.getElementById('pax-count').textContent = pax;
            document.getElementById('fare-total').textContent = 'NPR ' + ({{ $flight->base_fare_npr }} * pax).toLocaleString('en-US');
        }
    </script>
@endsection
