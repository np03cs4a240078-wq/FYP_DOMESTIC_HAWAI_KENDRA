@extends('passenger.layouts.app')
@section('title', 'My Dashboard')
@section('actions')
    
<a href="{{ route('flights.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
        
<i class="fa-solid fa-plane mr-1"></i> Book a flight
    
</a>
@endsection
@section('content')
    
{{-- Welcome + quick search --}}
    
<section class="bg-gradient-to-r from-red-700 via-red-600 to-rose-600 rounded-2xl p-6 text-white shadow-lg">
        
<h2 class="text-2xl font-extrabold">Namaste, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}!</h2>
        
<p class="text-red-100 text-sm mt-1">Where are you flying next?</p>
        
<form method="GET" action="{{ route('flights.index') }}"
              
class="mt-4 bg-white text-slate-800 rounded-2xl p-4 shadow-xl grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            
<div class="md:col-span-3">
                
<label for="origin" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">From</label>
                
<select id="origin" name="origin" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                    
@foreach ($cities as $code => $name)
                        
<option value="{{ $code }}" @selected($defaults['origin'] === $code)>{{ $name }} ({{ $code }})</option>
                    
@endforeach
                
</select>
            
</div>
            
<div class="md:col-span-3">
                
<label for="destination" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">To</label>
                
<select id="destination" name="destination" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                    
@foreach ($cities as $code => $name)
                        
<option value="{{ $code }}" @selected($defaults['destination'] === $code)>{{ $name }} ({{ $code }})</option>
                    
@endforeach
                
</select>
            
</div>
            
<div class="md:col-span-3">
                
<label for="date" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Date</label>
                
<input id="date" name="date" type="date" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}"
                       
class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500" />
            
</div>
            
<div class="md:col-span-1">
                
<label for="pax" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pax</label>
                
<select id="pax" name="pax" class="w-full border border-slate-300 rounded-xl px-2.5 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
                    
@for ($i = 1; $i <= $maxPax; $i++)
                        
<option value="{{ $i }}">{{ $i }}</option>
                    
@endfor
                
</select>
            
</div>
            
<div class="md:col-span-2">
                
<button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition shadow">
                    
<i class="fa-solid fa-magnifying-glass mr-1"></i> Search
                
</button>
            
</div>
        
</form>
    
</section>
    
@if (! auth()->user()->phone)
        
<div class="bg-amber-50 border border-amber-200 text-amber-800 text-sm px-4 py-3 rounded-xl flex items-center justify-between gap-3">
            
<span><i class="fa-solid fa-circle-info mr-1"></i> Add your phone number so the airline can reach you about your flights.</span>
            
<a href="{{ route('profile.edit') }}" class="text-xs font-bold underline whitespace-nowrap">Update profile</a>
        
</div>
    
@endif
    
{{-- Summary cards --}}
    
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        
@include('admin.partials.stat-card', [
            
'icon' => 'fa-plane-departure', 'label' => 'Upcoming trips', 'value' => $stats['upcoming'],
        
])
        
@include('admin.partials.stat-card', [
            
'icon' => 'fa-ticket', 'label' => 'All bookings', 'value' => $stats['total'], 'tone' => 'bg-sky-50 text-sky-600',
        
])
        
@include('admin.partials.stat-card', [
            
'icon' => 'fa-hourglass-half', 'label' => 'Awaiting payment', 'value' => $stats['pending'], 'tone' => 'bg-amber-50 text-amber-600',
        
])
        
@include('admin.partials.stat-card', [
            
'icon' => 'fa-money-bill-wave', 'label' => 'Total paid', 'value' => 'NPR '.number_format($stats['spent']), 'tone' => 'bg-emerald-50 text-emerald-600',
        
])
    
</section>
    
<section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
{{-- Next trip --}}
        
<div class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            
<h2 class="font-bold text-slate-900 mb-4"><i class="fa-solid fa-plane-up text-red-600 mr-1"></i> Your next trip</h2>
            
@if ($nextTrip)
                
<div class="border border-slate-200 rounded-2xl p-5">
                    
<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        
<div class="text-sm text-slate-500">
                            
Booking <span class="font-mono font-bold text-slate-800">{{ $nextTrip->reference }}</span>
                            
· {{ $nextTrip->passengers }} {{ \Illuminate\Support\Str::plural('passenger', $nextTrip->passengers) }}
                        
</div>
                        
@include('passenger.partials.status-badge', ['status' => $nextTrip->status])
                    
</div>
                    
@include('passenger.partials.flight-summary', ['flight' => $nextTrip->flight, 'travelDate' => $nextTrip->travel_date])
                    
<div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                        
<div class="text-sm text-slate-600">
                            
<i class="fa-regular fa-clock mr-1 text-red-600"></i> Departs {{ $nextTrip->departsAt()->diffForHumans() }}
                        
</div>
                        
<div class="flex gap-2">
                            
@if ($nextTrip->canBePaid())
                                
<a href="{{ route('payments.create', $nextTrip) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
                                    
<i class="fa-solid fa-credit-card mr-1"></i> Pay NPR {{ number_format($nextTrip->total_amount) }}
                                
</a>
                            
@endif
                            
<a href="{{ route('bookings.show', $nextTrip) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                
View booking
                            
</a>
                        
</div>
                    
</div>
                
</div>
                
@if ($upcoming->isNotEmpty())
                    
<h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mt-5 mb-2">Later trips</h3>
                    
<div class="divide-y divide-slate-100">
                        
@foreach ($upcoming as $booking)
                            
<a href="{{ route('bookings.show', $booking) }}" class="flex items-center justify-between py-2.5 hover:bg-slate-50 -mx-2 px-2 rounded-lg">
                                
<div>
                                    
<div class="text-sm font-semibold text-slate-800">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</div>
                                    
<div class="text-xs text-slate-500">{{ $booking->travel_date->format('D, d M Y') }} · {{ $booking->flight->departure_time }} · {{ $booking->flight->airline }}</div>
                                
</div>
                                
@include('passenger.partials.status-badge', ['status' => $booking->status])
                            
</a>
                        
@endforeach
                    
</div>
                
@endif
            
@else
                
<div class="text-center py-10">
                    
<div class="w-14 h-14 mx-auto rounded-full bg-red-50 text-red-600 flex items-center justify-center text-xl mb-3">
                        
<i class="fa-solid fa-suitcase-rolling"></i>
                    
</div>
                    
<p class="text-sm text-slate-600">You have no upcoming trips.</p>
                    
<a href="{{ route('flights.index') }}" class="inline-block mt-3 px-4 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">Search flights</a>
                
</div>
            
@endif
        
</div>
        
{{-- Account --}}
        
<div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            
<div class="flex items-center justify-between mb-4">
                
<h2 class="font-bold text-slate-900"><i class="fa-solid fa-id-card text-red-600 mr-1"></i> My account</h2>
                
<a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-red-600 hover:underline">Edit</a>
            
</div>
            
<div class="flex items-center gap-3 mb-4">
                
<div class="w-12 h-12 rounded-full bg-red-600 text-white flex items-center justify-center text-lg font-bold">
                    
{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                
</div>
                
<div class="min-w-0">
                    
<div class="font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</div>
                    
<div class="text-xs text-slate-500">Member since {{ auth()->user()->created_at?->format('M Y') }}</div>
                
</div>
            
</div>
            
<dl class="text-sm space-y-2">
                
<div class="flex justify-between gap-3"><dt class="text-slate-500">Email</dt><dd class="font-semibold text-slate-700 truncate">{{ auth()->user()->email }}</dd></div>
                
<div class="flex justify-between gap-3"><dt class="text-slate-500">Phone</dt><dd class="font-semibold text-slate-700">{{ auth()->user()->phone ?: 'Not added' }}</dd></div>
            
</dl>
            
<div class="grid grid-cols-2 gap-2 mt-5">
                
<a href="{{ route('bookings.index') }}" class="text-center px-3 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition"><i class="fa-solid fa-ticket mr-1"></i> Bookings</a>
                
<a href="{{ route('payments.index') }}" class="text-center px-3 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition"><i class="fa-solid fa-receipt mr-1"></i> Payments</a>
            
</div>
        
</div>
    
</section>
    
{{-- Recent bookings --}}
    
<section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        
<div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            
<h2 class="font-bold text-slate-900"><i class="fa-solid fa-clock-rotate-left text-red-600 mr-1"></i> Recent bookings</h2>
            
<a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-red-600 hover:underline">View all</a>
        
</div>
        
@include('passenger.bookings._table', ['bookings' => $recentBookings])
    
</section>
@endsection
