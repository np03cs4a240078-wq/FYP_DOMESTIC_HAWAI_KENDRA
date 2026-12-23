{{-- One flight's route, times and airline. Needs $flight and $cities; $travelDate is optional. --}}
<div class="flex items-center gap-4">
    
<div class="text-center">
        
<div class="text-2xl font-extrabold text-slate-900">{{ $flight->origin }}</div>
        
<div class="text-xs text-slate-500">{{ $cities[$flight->origin] ?? $flight->origin }}</div>
        
<div class="text-sm font-semibold text-slate-700 mt-1">{{ $flight->departure_time }}</div>
    
</div>
    
<div class="flex-1 flex flex-col items-center text-slate-400 min-w-[80px]">
        
<div class="text-[11px] font-semibold">{{ $flight->airline }} · {{ $flight->flight_number }}</div>
        
<div class="w-full flex items-center gap-1 my-1">
            
<span class="h-px flex-1 bg-slate-300"></span>
            
<i class="fa-solid fa-plane text-red-600"></i>
            
<span class="h-px flex-1 bg-slate-300"></span>
        
</div>
        
<div class="text-[11px]">
            
@isset($travelDate) {{ $travelDate->format('D, d M Y') }} · @endisset ~{{ $flight->distance_km }} km
        
</div>
    
</div>
    
<div class="text-center">
        
<div class="text-2xl font-extrabold text-slate-900">{{ $flight->destination }}</div>
        
<div class="text-xs text-slate-500">{{ $cities[$flight->destination] ?? $flight->destination }}</div>
        
<div class="text-sm font-semibold text-slate-700 mt-1">{{ $flight->arrival_time }}</div>
    
</div>
</div>
