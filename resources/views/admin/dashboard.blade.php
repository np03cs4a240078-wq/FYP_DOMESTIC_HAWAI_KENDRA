@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('actions')
    <a href="{{ route('admin.flights.create') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
        <i class="fa-solid fa-plus mr-1"></i> Add flight
    </a>
@endsection

@section('content')
    {{-- Summary cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @include('admin.partials.stat-card', [
            'icon' => 'fa-plane', 'label' => 'Flights', 'value' => number_format($stats['flights']),
            'hint' => $stats['routes'].' routes',
        ])
        @include('admin.partials.stat-card', [
            'icon' => 'fa-chair', 'label' => 'Seats available', 'value' => number_format($stats['seats']),
            'hint' => 'across all flights', 'tone' => 'bg-sky-50 text-sky-600',
        ])
        @include('admin.partials.stat-card', [
            'icon' => 'fa-money-bill-wave', 'label' => 'Average fare', 'value' => 'NPR '.number_format($stats['avg_fare']),
            'hint' => 'per passenger', 'tone' => 'bg-emerald-50 text-emerald-600',
        ])
        @include('admin.partials.stat-card', [
            'icon' => 'fa-users', 'label' => 'Passengers', 'value' => number_format($stats['passengers']),
            'hint' => $stats['admins'].' '.\Illuminate\Support\Str::plural('admin', $stats['admins']), 'tone' => 'bg-amber-50 text-amber-600',
        ])
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Flights per airline --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-building text-red-600 mr-1"></i> Flights by airline</h2>
            @php $maxFlights = max(1, (int) $airlines->max('flights')); @endphp
            <div class="space-y-4">
                @forelse ($airlines as $airline)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-semibold text-slate-700">{{ $airline->airline }}</span>
                            <span class="tabular-nums text-slate-500">{{ $airline->flights }} flights · {{ $airline->seats }} seats</span>
                        </div>
                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-red-600 rounded-full" style="width: {{ round($airline->flights / $maxFlights * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No flights yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Low seat availability --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-1"></i> Low seat availability</h2>
            <div class="divide-y divide-slate-100">
                @forelse ($lowSeatFlights as $flight)
                    <a href="{{ route('admin.flights.edit', $flight) }}" class="flex items-center justify-between py-2.5 hover:bg-slate-50 -mx-2 px-2 rounded-lg">
                        <div>
                            <div class="text-sm font-semibold text-slate-800">
                                {{ $flight->origin }} → {{ $flight->destination }}
                                <span class="text-xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded ml-1">{{ $flight->flight_number }}</span>
                            </div>
                            <div class="text-xs text-slate-500">{{ $flight->airline }} · {{ $flight->departure_time }}</div>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $flight->seats_available === 0 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $flight->seats_available === 0 ? 'Full' : $flight->seats_available.' left' }}
                        </span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">All flights have more than {{ $lowSeats }} seats.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent registrations --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900"><i class="fa-solid fa-user-plus text-red-600 mr-1"></i> Newest accounts</h2>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-red-600 hover:underline">View all</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentUsers as $user)
                    <div class="flex items-center gap-3 py-2.5">
                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-sm font-bold shrink-0">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-semibold text-slate-800 truncate">{{ $user->name }}</div>
                            <div class="text-xs text-slate-500 truncate">{{ $user->email }}</div>
                        </div>
                        <span class="text-xs text-slate-400 whitespace-nowrap">{{ $user->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No accounts yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Routes and fares --}}
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-slate-900"><i class="fa-solid fa-route text-red-600 mr-1"></i> Routes and fares</h2>
            <a href="{{ route('admin.flights.index') }}" class="text-xs font-semibold text-red-600 hover:underline">Manage flights</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="text-left font-semibold px-5 py-3">Route</th>
                        <th class="text-right font-semibold px-5 py-3">Flights</th>
                        <th class="text-right font-semibold px-5 py-3">Lowest fare</th>
                        <th class="text-right font-semibold px-5 py-3">Highest fare</th>
                        <th class="text-right font-semibold px-5 py-3">Seats</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($routes as $route)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.flights.index', ['origin' => $route->origin, 'destination' => $route->destination]) }}" class="font-semibold text-slate-800 hover:text-red-600">
                                    {{ $cities[$route->origin] ?? $route->origin }} → {{ $cities[$route->destination] ?? $route->destination }}
                                </a>
                                <span class="text-xs text-slate-400 ml-1">{{ $route->origin }}-{{ $route->destination }}</span>
                            </td>
                            <td class="px-5 py-3 text-right tabular-nums">{{ $route->flights }}</td>
                            <td class="px-5 py-3 text-right tabular-nums">NPR {{ number_format($route->min_fare) }}</td>
                            <td class="px-5 py-3 text-right tabular-nums">NPR {{ number_format($route->max_fare) }}</td>
                            <td class="px-5 py-3 text-right tabular-nums">{{ $route->seats }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">No routes yet. Add a flight to get started.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
