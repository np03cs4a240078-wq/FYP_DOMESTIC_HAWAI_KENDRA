<div class="bg-gradient-to-r from-red-700 via-red-600 to-rose-600 rounded-2xl p-6 md:p-8 text-white shadow-lg">
    <h1 class="text-2xl md:text-3xl font-extrabold">Domestic Flights Across Nepal</h1>
    <p class="text-red-100 text-sm mt-1">
        Search routes between {{ $cities[config('flights.hub')] }} ({{ config('flights.hub') }}) and {{ implode(', ', $quickRoutes) }} (and vice versa).
    </p>

    <form method="GET" action="{{ route('flights.index') }}"
          class="mt-5 bg-white text-slate-800 rounded-2xl p-4 shadow-xl grid grid-cols-1 md:grid-cols-12 gap-3 items-end">

        <div class="md:col-span-3">
            <label for="origin" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">From</label>
            <select id="origin" name="origin"
                    class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                @foreach ($cities as $code => $name)
                    <option value="{{ $code }}" @selected($filters['origin'] === $code)>{{ $name }} ({{ $code }})</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-1 flex justify-center">
            <button type="button" onclick="swapCities()" title="Swap origin and destination"
                    class="w-10 h-10 rounded-full border border-slate-300 hover:bg-slate-100 text-slate-600 flex items-center justify-center transition">
                <i class="fa-solid fa-right-left"></i>
            </button>
        </div>

        <div class="md:col-span-3">
            <label for="destination" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">To</label>
            <select id="destination" name="destination"
                    class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                @foreach ($cities as $code => $name)
                    <option value="{{ $code }}" @selected($filters['destination'] === $code)>{{ $name }} ({{ $code }})</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label for="date" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Date</label>
            <input id="date" name="date" type="date" value="{{ $filters['date'] }}"
                   class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500" />
        </div>

        <div class="md:col-span-1">
            <label for="pax" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pax</label>
            <select id="pax" name="pax"
                    class="w-full border border-slate-300 rounded-xl px-2.5 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                @for ($i = 1; $i <= $maxPax; $i++)
                    <option value="{{ $i }}" @selected($filters['pax'] === $i)>{{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="md:col-span-2">
            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition shadow">
                Search
            </button>
        </div>
    </form>

    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
        <span class="text-red-100 font-semibold mr-1">Routes:</span>
        @foreach ($quickRoutes as $code)
            <a href="{{ route('flights.index', ['origin' => config('flights.hub'), 'destination' => $code, 'date' => $filters['date'], 'pax' => $filters['pax']]) }}"
               class="bg-white/15 hover:bg-white/25 px-3 py-1 rounded-full transition">
                {{ config('flights.hub') }} ↔ {{ $code }}
            </a>
        @endforeach
    </div>
</div>
