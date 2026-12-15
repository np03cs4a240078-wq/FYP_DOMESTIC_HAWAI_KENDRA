<div>
    <h3 class="text-base font-bold text-slate-900 mb-3">
        Distance-Based Fares (NPR {{ number_format(config('flights.fare_range.min')) }} – {{ number_format(config('flights.fare_range.max')) }})
    </h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($routeSummaries as $summary)
            <a href="{{ route('flights.index', ['origin' => config('flights.hub'), 'destination' => $summary->destination, 'date' => $filters['date'], 'pax' => $filters['pax']]) }}"
               class="bg-white border border-slate-200 hover:border-red-400 rounded-xl p-4 transition shadow-sm block">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-sm text-slate-900">{{ config('flights.hub') }} ↔ {{ $summary->destination }}</span>
                    <span class="text-xs text-slate-500">~{{ $summary->distance_km }} km</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">{{ $cities[$summary->destination] ?? $summary->destination }}</p>
                <p class="text-sm font-bold text-red-600 mt-2">From NPR {{ number_format($summary->min_fare) }}</p>
            </a>
        @endforeach
    </div>
</div>
