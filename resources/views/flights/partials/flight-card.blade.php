<div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 flex-wrap">
            <span class="font-bold text-slate-900">{{ $flight->airline }}</span>
            <span class="text-xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $flight->flight_number }}</span>
            <span class="text-xs text-slate-500">• {{ $flight->seats_available }} seats left</span>
        </div>
        <div class="text-sm font-semibold text-slate-700 mt-1">
            {{ $flight->origin }} ({{ $flight->departure_time }}) → {{ $flight->destination }} ({{ $flight->arrival_time }})
            <span class="text-xs font-normal text-slate-500">• ~{{ $flight->distance_km }} km</span>
        </div>
    </div>

    <div class="flex items-center justify-between sm:justify-end gap-4">
        <div class="sm:text-right">
            <div class="text-xs text-slate-500">{{ $filters['pax'] }} pax × NPR {{ number_format($flight->base_fare_npr) }}</div>
            <div class="text-lg font-extrabold text-red-600">NPR {{ number_format($flight->fareFor($filters['pax'])) }}</div>
        </div>

        @auth
            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3.5 py-2 rounded-xl">Ready</span>
        @else
            <button type="button" onclick="switchSection('auth')"
                    class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                Login to Select
            </button>
        @endauth
    </div>
</div>
