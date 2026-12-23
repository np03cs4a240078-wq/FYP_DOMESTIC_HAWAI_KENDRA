@php
    
$styles = [
        
'pending' => ['bg-amber-50 text-amber-700 border-amber-200', 'fa-hourglass-half', 'Awaiting payment'],
        
'confirmed' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'fa-circle-check', 'Confirmed'],
        
'cancelled' => ['bg-slate-100 text-slate-500 border-slate-200', 'fa-ban', 'Cancelled'],
        
'paid' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'fa-circle-check', 'Paid'],
        
'refunded' => ['bg-sky-50 text-sky-700 border-sky-200', 'fa-rotate-left', 'Refunded'],
    
];
    
[$class, $icon, $label] = $styles[$status] ?? ['bg-slate-100 text-slate-600 border-slate-200', 'fa-circle', ucfirst($status)];
@endphp
<span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-1 rounded-full border whitespace-nowrap {{ $class }}">
    
<i class="fa-solid {{ $icon }}"></i> {{ $label }}
</span>
