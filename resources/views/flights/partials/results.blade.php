<div class="space-y-3">
    <h2 class="text-lg font-bold text-slate-900">
        Flights: {{ $cities[$filters['origin']] }} ({{ $filters['origin'] }}) → {{ $cities[$filters['destination']] }} ({{ $filters['destination'] }})
    </h2>

    @if ($filters['origin'] === $filters['destination'])
        <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-xl text-sm">
            Please choose different origin and destination airports.
        </div>
    @elseif ($flights->isEmpty())
        <div class="bg-white border border-slate-200 text-slate-600 p-4 rounded-xl text-sm">
            No flights found for this route.
        </div>
    @else
        <div class="space-y-3">
            @foreach ($flights as $flight)
                @include('flights.partials.flight-card', ['flight' => $flight])
            @endforeach
        </div>
    @endif
</div>
