<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
            <tr>
                <th class="text-left font-semibold px-5 py-3">Reference</th>
                <th class="text-left font-semibold px-5 py-3">Route</th>
                <th class="text-left font-semibold px-5 py-3">Travel date</th>
                <th class="text-right font-semibold px-5 py-3">Passengers</th>
                <th class="text-right font-semibold px-5 py-3">Amount</th>
                <th class="text-left font-semibold px-5 py-3">Status</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($bookings as $booking)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-mono font-bold text-slate-800">{{ $booking->reference }}</td>
                    <td class="px-5 py-3">
                        <div class="font-semibold text-slate-800">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</div>
                        <div class="text-xs text-slate-500">{{ $booking->flight->airline }} · {{ $booking->flight->flight_number }}</div>
                    </td>
                    <td class="px-5 py-3 whitespace-nowrap">
                        {{ $booking->travel_date->format('d M Y') }}
                        <span class="text-xs text-slate-500">{{ $booking->flight->departure_time }}</span>
                    </td>
                    <td class="px-5 py-3 text-right tabular-nums">{{ $booking->passengers }}</td>
                    <td class="px-5 py-3 text-right tabular-nums whitespace-nowrap">NPR {{ number_format($booking->total_amount) }}</td>
                    <td class="px-5 py-3">@include('passenger.partials.status-badge', ['status' => $booking->status])</td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        @if ($booking->canBePaid())
                            <a href="{{ route('payments.create', $booking) }}" class="text-xs font-semibold text-red-600 hover:underline mr-3">Pay</a>
                        @endif
                        <a href="{{ route('bookings.show', $booking) }}" class="text-xs font-semibold text-slate-600 hover:text-red-600">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                        No bookings yet. <a href="{{ route('flights.index') }}" class="font-semibold text-red-600 hover:underline">Search flights</a> to make your first one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
