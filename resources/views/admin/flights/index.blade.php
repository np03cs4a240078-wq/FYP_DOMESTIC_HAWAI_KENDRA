@extends('admin.layouts.app')

@section('title', 'Flights')

@section('actions')
    <a href="{{ route('admin.flights.create') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
        <i class="fa-solid fa-plus mr-1"></i> Add flight
    </a>
@endsection

@section('content')
    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.flights.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <div>
            <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Flight no. or airline</label>
            <input id="search" name="search" type="text" value="{{ $filters['search'] }}" placeholder="e.g. U4-300"
                   class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
        </div>
        @foreach (['origin' => 'From', 'destination' => 'To'] as $field => $label)
            <div>
                <label for="{{ $field }}" class="block text-xs font-semibold text-slate-600 mb-1">{{ $label }}</label>
                <select id="{{ $field }}" name="{{ $field }}" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">Any city</option>
                    @foreach ($cities as $code => $name)
                        <option value="{{ $code }}" @selected($filters[$field] === $code)>{{ $name }} ({{ $code }})</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2 rounded-xl text-sm transition">
                <i class="fa-solid fa-filter mr-1"></i> Filter
            </button>
            <a href="{{ route('admin.flights.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Reset</a>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Flight</th>
                        <th class="text-left font-semibold px-5 py-3">Route</th>
                        <th class="text-left font-semibold px-5 py-3">Schedule</th>
                        <th class="text-right font-semibold px-5 py-3">Fare</th>
                        <th class="text-right font-semibold px-5 py-3">Seats</th>
                        <th class="text-right font-semibold px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($flights as $flight)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <div class="font-semibold text-slate-800">{{ $flight->airline }}</div>
                                <span class="text-xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $flight->flight_number }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="font-semibold text-slate-800">{{ $flight->origin }} → {{ $flight->destination }}</div>
                                <div class="text-xs text-slate-500">{{ $cities[$flight->origin] ?? '' }} to {{ $cities[$flight->destination] ?? '' }} · {{ $flight->distance_km }} km</div>
                            </td>
                            <td class="px-5 py-3 tabular-nums">{{ $flight->departure_time }} – {{ $flight->arrival_time }}</td>
                            <td class="px-5 py-3 text-right tabular-nums font-semibold">NPR {{ number_format($flight->base_fare_npr) }}</td>
                            <td class="px-5 py-3 text-right">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full tabular-nums
                                    {{ $flight->seats_available === 0 ? 'bg-red-50 text-red-700' : ($flight->seats_available <= 5 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                    {{ $flight->seats_available }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.flights.edit', $flight) }}" title="Edit"
                                       class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 flex items-center justify-center transition">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.flights.destroy', $flight) }}"
                                          onsubmit="return confirm('Delete flight {{ $flight->flight_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete"
                                                class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">No flights match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $flights->links() }}
@endsection
