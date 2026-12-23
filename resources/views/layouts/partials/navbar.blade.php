<header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    
<div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
        
<a href="{{ route('flights.index') }}" class="flex items-center gap-3">
            
<div class="w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center text-lg shadow">
                
<i class="fa-solid fa-plane-departure"></i>
            
</div>
            
<span class="text-xl font-extrabold tracking-tight text-slate-900">
                
Domestic <span class="text-red-600">Hawai Kendra</span>
            
</span>
        
</a>
        
<div class="flex items-center gap-2">
            
@auth
                
@if (auth()->user()->isAdmin())
                    
<a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
                        
<i class="fa-solid fa-gauge-high mr-1"></i> Admin Dashboard
                    
</a>
                
@endif
                
<a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    
<i class="fa-solid fa-user mr-1 text-red-600"></i> {{ auth()->user()->name }} · My Dashboard
                
</a>
                
<form method="POST" action="{{ route('auth.logout') }}">
                    
@csrf
                    
<button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-900 text-white transition">
                        
Logout
                    
</button>
                
</form>
            
@else
                
<button id="btn-landing" type="button" onclick="switchSection('landing')"
                        
class="px-4 py-2 rounded-xl text-sm font-semibold {{ $errors->any() ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-red-600 text-white' }} transition">
                    
Search Flights
                
</button>
                
<button id="btn-auth" type="button" onclick="switchSection('auth')"
                        
class="px-4 py-2 rounded-xl text-sm font-semibold {{ $errors->any() ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition">
                    
Login / Register
                
</button>
            
@endauth
        
</div>
    
</div>
</header>
