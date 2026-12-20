<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard') · Admin · {{ config('flights.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    @php
        $nav = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'fa-gauge-high', 'label' => 'Dashboard'],
            ['route' => 'admin.flights.index', 'match' => 'admin.flights.*', 'icon' => 'fa-plane', 'label' => 'Flights'],
            ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'fa-users', 'label' => 'Passengers'],
        ];
        $soon = [
            ['icon' => 'fa-ticket', 'label' => 'Bookings'],
            ['icon' => 'fa-credit-card', 'label' => 'Payments'],
        ];
    @endphp

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-300 flex flex-col -translate-x-full lg:translate-x-0 lg:static transition-transform">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 py-5 border-b border-slate-800">
                <div class="w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center text-lg shadow">
                    <i class="fa-solid fa-plane-departure"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-extrabold text-white">Hawai Kendra</div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-red-400">Admin Panel</div>
                </div>
            </a>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm font-semibold">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $active ? 'bg-red-600 text-white shadow' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="pt-4 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-500">Coming soon</div>
                @foreach ($soon as $item)
                    <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-500 cursor-not-allowed" title="Available once booking is built">
                        <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                        <span class="ml-auto text-[10px] bg-slate-800 px-2 py-0.5 rounded-full">Soon</span>
                    </div>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-slate-800 space-y-2 text-sm">
                <a href="{{ route('flights.index') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-800 hover:text-white transition">
                    <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i> View website
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-800 hover:text-white transition">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div id="admin-overlay" class="fixed inset-0 z-30 bg-slate-900/50 hidden lg:hidden" onclick="toggleSidebar()"></div>

        {{-- Main --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-sm">
                <div class="px-4 lg:px-8 py-3 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="toggleSidebar()" class="lg:hidden w-9 h-9 rounded-xl bg-slate-100 text-slate-700">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <h1 class="text-lg font-extrabold tracking-tight text-slate-900">@yield('title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        @yield('actions')
                        <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-slate-700 bg-slate-100 px-3 py-2 rounded-xl">
                            <i class="fa-solid fa-user-shield text-red-600"></i> {{ auth()->user()->name }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 lg:px-8 py-6 space-y-6">
                @include('layouts.partials.alerts')

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
            document.getElementById('admin-overlay').classList.toggle('hidden');
        }
    </script>
</body>
</html>
