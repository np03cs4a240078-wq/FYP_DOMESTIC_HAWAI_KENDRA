<!DOCTYPE html>
<html lang="en">
<head>
    
<meta charset="UTF-8" />
    
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
<title>@yield('title', 'My Dashboard') · {{ config('flights.name') }}</title>
    
<script src="https://cdn.tailwindcss.com"></script>
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
<style>
        
body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    
</style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    
@php
        
$nav = [
            
['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'fa-gauge-high', 'label' => 'Dashboard'],
            
['route' => 'flights.index', 'match' => 'flights.*', 'icon' => 'fa-magnifying-glass', 'label' => 'Search flights'],
            
['route' => 'bookings.index', 'match' => ['bookings.*', 'payments.create'], 'icon' => 'fa-ticket', 'label' => 'My bookings'],
            
['route' => 'payments.index', 'match' => 'payments.index', 'icon' => 'fa-receipt', 'label' => 'Payment history'],
            
['route' => 'profile.edit', 'match' => 'profile.*', 'icon' => 'fa-user-pen', 'label' => 'My profile'],
        
];
    
@endphp
    
<div class="flex min-h-screen">
        
{{-- Sidebar --}}
        
<aside id="passenger-sidebar"
               
class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-300 flex flex-col -translate-x-full lg:translate-x-0 lg:static transition-transform">
            
<a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-5 py-5 border-b border-slate-800">
                
<div class="w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center text-lg shadow">
                    
<i class="fa-solid fa-plane-departure"></i>
                
</div>
                
<div class="leading-tight">
                    
<div class="text-sm font-extrabold text-white">Hawai Kendra</div>
                    
<div class="text-[11px] font-semibold uppercase tracking-wider text-red-400">My Account</div>
                
</div>
            
</a>
            
<nav class="flex-1 px-3 py-4 space-y-1 text-sm font-semibold">
                
@foreach ($nav as $item)
                    
@php $active = request()->routeIs(...(array) $item['match']); @endphp
                    
<a href="{{ route($item['route']) }}"
                       
class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $active ? 'bg-red-600 text-white shadow' : 'hover:bg-slate-800 hover:text-white' }}">
                        
<i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i> {{ $item['label'] }}
                    
</a>
                
@endforeach
                
<div class="pt-4 pb-1 px-3 text-[11px] uppercase tracking-wider text-slate-500">Coming soon</div>
                
<div class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-500 cursor-not-allowed" title="Available once support staff accounts are built">
                    
<i class="fa-solid fa-headset w-5 text-center"></i> Chat with support
                    
<span class="ml-auto text-[10px] bg-slate-800 px-2 py-0.5 rounded-full">Soon</span>
                
</div>
            
</nav>
            
<div class="px-3 py-4 border-t border-slate-800 space-y-2 text-sm">
                
@if (auth()->user()->isAdmin())
                    
<a href="{{ route('admin.dashboard') }}"
                       
class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-800 hover:text-white transition">
                        
<i class="fa-solid fa-user-shield w-5 text-center"></i> Admin dashboard
                    
</a>
                
@endif
                
<form method="POST" action="{{ route('auth.logout') }}">
                    
@csrf
                    
<button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-800 hover:text-white transition">
                        
<i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Logout
                    
</button>
                
</form>
            
</div>
        
</aside>
        
<div id="passenger-overlay" class="fixed inset-0 z-30 bg-slate-900/50 hidden lg:hidden" onclick="toggleSidebar()"></div>
        
{{-- Main --}}
        
<div class="flex-1 min-w-0 flex flex-col">
            
<header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-sm">
                
<div class="px-4 lg:px-8 py-3 flex items-center justify-between gap-4">
                    
<div class="flex items-center gap-3">
                        
<button type="button" onclick="toggleSidebar()" class="lg:hidden w-9 h-9 rounded-xl bg-slate-100 text-slate-700">
                            
<i class="fa-solid fa-bars"></i>
                        
</button>
                        
<h1 class="text-lg font-extrabold tracking-tight text-slate-900">@yield('title', 'My Dashboard')</h1>
                    
</div>
                    
<div class="flex items-center gap-3">
                        
@yield('actions')
                        
<a href="{{ route('profile.edit') }}" class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-2 rounded-xl transition">
                            
<i class="fa-solid fa-user text-red-600"></i> {{ auth()->user()->name }}
                        
</a>
                    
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
            
document.getElementById('passenger-sidebar').classList.toggle('-translate-x-full');
            
document.getElementById('passenger-overlay').classList.toggle('hidden');
        
}
    
</script>
</body>
</html>
