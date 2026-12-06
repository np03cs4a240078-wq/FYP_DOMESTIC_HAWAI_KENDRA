<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $appName }} — Domestic Flights Nepal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

  @php
    $cities = [
      'KTM' => 'Kathmandu',
      'PKR' => 'Pokhara',
      'BWA' => 'Bhairahawa',
      'BIR' => 'Biratnagar',
      'BDP' => 'Bhadrapur',
      'BHR' => 'Bharatpur',
      'KEP' => 'Nepalgunj',
      'DHI' => 'Dhangadhi',
    ];
    $openAuth = $errors->any();
  @endphp

  <!-- Top Strip -->
  <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
      <span><i class="fa-solid fa-plane-up text-sky-400 mr-1"></i> Nepal Domestic Flight Portal (MySQL Connected)</span>
      <span>Fares: <strong>NPR 6,000 – 10,000</strong> (Distance-Based)</span>
    </div>
  </div>

  <!-- Navbar -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-3 cursor-pointer" onclick="switchSection('landing')">
        <div class="w-10 h-10 rounded-xl bg-red-600 text-white flex items-center justify-center text-lg shadow">
          <i class="fa-solid fa-plane-departure"></i>
        </div>
        <div>
          <span class="text-xl font-extrabold tracking-tight text-slate-900">Domestic <span class="text-red-600">Hawai Kendra</span></span>
          <p class="text-[11px] text-slate-500 -mt-1">Sasto-Style Domestic Flight Search</p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        @auth
          <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-3 py-2 rounded-xl">
            <i class="fa-solid fa-user mr-1 text-red-600"></i> {{ auth()->user()->name }}
          </span>
          <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-900 text-white transition">
              Logout
            </button>
          </form>
        @else
          <button id="btn-landing" onclick="switchSection('landing')" class="px-4 py-2 rounded-xl text-sm font-semibold {{ $openAuth ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-red-600 text-white' }} transition">
            Search Flights
          </button>
          <button id="btn-auth" onclick="switchSection('auth')" class="px-4 py-2 rounded-xl text-sm font-semibold {{ $openAuth ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition">
            Login / Register
          </button>
        @endauth
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6 space-y-4">

    @if (session('status'))
      <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="bg-red-50 border border-red-200 text-red-800 text-xs font-semibold px-4 py-3 rounded-xl">
        {{ $errors->first() }}
      </div>
    @endif

    <!-- ==================== LANDING & SEARCH ==================== -->
    <section id="section-landing" class="{{ $openAuth ? 'hidden' : '' }} space-y-6">
      <div class="bg-gradient-to-r from-red-700 via-red-600 to-rose-600 rounded-2xl p-6 md:p-8 text-white shadow-lg">
        <h1 class="text-2xl md:text-3xl font-extrabold">Domestic Flights Across Nepal</h1>
        <p class="text-red-100 text-sm mt-1">Search routes between Kathmandu (KTM) and PKR, BWA, BIR, BDP, BHR, KEP, DHI (and vice versa).</p>

        <form method="GET" action="{{ url('/') }}" class="mt-5 bg-white text-slate-800 rounded-2xl p-4 shadow-xl grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
          <div class="md:col-span-3">
            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">From</label>
            <select id="origin" name="origin" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
              @foreach ($cities as $code => $name)
                <option value="{{ $code }}" {{ $filters['origin'] === $code ? 'selected' : '' }}>{{ $name }} ({{ $code }})</option>
              @endforeach
            </select>
          </div>

          <div class="md:col-span-1 flex justify-center">
            <button type="button" onclick="swapCities()" title="Swap Origin & Destination" class="w-10 h-10 rounded-full border border-slate-300 hover:bg-slate-100 text-slate-600 flex items-center justify-center transition">
              <i class="fa-solid fa-right-left"></i>
            </button>
          </div>

          <div class="md:col-span-3">
            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">To</label>
            <select id="destination" name="destination" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
              @foreach ($cities as $code => $name)
                <option value="{{ $code }}" {{ $filters['destination'] === $code ? 'selected' : '' }}>{{ $name }} ({{ $code }})</option>
              @endforeach
            </select>
          </div>

          <div class="md:col-span-2">
            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Date</label>
            <input name="date" type="date" value="{{ $filters['date'] }}" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500" />
          </div>

          <div class="md:col-span-1">
            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pax</label>
            <select name="pax" class="w-full border border-slate-300 rounded-xl px-2.5 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-red-500">
              @for ($i = 1; $i <= 4; $i++)
                <option value="{{ $i }}" {{ (int) $filters['pax'] === $i ? 'selected' : '' }}>{{ $i }}</option>
              @endfor
            </select>
          </div>

          <div class="md:col-span-2">
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition shadow">
              Search
            </button>
          </div>
        </form>

        <!-- Quick Route Links -->
        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
          <span class="text-red-100 font-semibold mr-1">Routes:</span>
          @foreach (['PKR', 'BWA', 'BIR', 'BDP', 'BHR', 'KEP', 'DHI'] as $code)
            <a href="{{ url('/?origin=KTM&destination=' . $code . '&date=' . $filters['date'] . '&pax=' . $filters['pax']) }}" class="bg-white/15 hover:bg-white/25 px-3 py-1 rounded-full transition">
              KTM ↔ {{ $code }}
            </a>
          @endforeach
        </div>
      </div>

      <!-- Flights From MySQL -->
      <div class="space-y-3">
        <h2 class="text-lg font-bold text-slate-900">
          Flights: {{ $cities[$filters['origin']] ?? $filters['origin'] }} ({{ $filters['origin'] }}) → {{ $cities[$filters['destination']] ?? $filters['destination'] }} ({{ $filters['destination'] }})
        </h2>

        @if ($filters['origin'] === $filters['destination'])
          <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-xl text-sm">
            Please choose different origin and destination airports.
          </div>
        @elseif ($flights->isEmpty())
          <div class="bg-white border border-slate-200 text-slate-600 p-4 rounded-xl text-sm">
            No flights found for this route in MySQL.
          </div>
        @else
          <div class="space-y-3">
            @foreach ($flights as $f)
              @php $total = $f->base_fare_npr * $filters['pax']; @endphp
              <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-slate-900">{{ $f->airline }}</span>
                    <span class="text-xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $f->flight_number }}</span>
                    <span class="text-xs text-slate-500">• {{ $f->seats_available }} seats left</span>
                  </div>
                  <div class="text-sm font-semibold text-slate-700 mt-1">
                    {{ $f->origin }} ({{ $f->departure_time }}) → {{ $f->destination }} ({{ $f->arrival_time }})
                    <span class="text-xs font-normal text-slate-500">• ~{{ $f->distance_km }} km</span>
                  </div>
                </div>
                <div class="flex items-center justify-between sm:justify-end gap-4">
                  <div class="sm:text-right">
                    <div class="text-xs text-slate-500">{{ $filters['pax'] }} pax × NPR {{ number_format($f->base_fare_npr) }}</div>
                    <div class="text-lg font-extrabold text-red-600">NPR {{ number_format($total) }}</div>
                  </div>
                  @auth
                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3.5 py-2 rounded-xl">Ready</span>
                  @else
                    <button type="button" onclick="switchSection('auth')" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                      Login to Select
                    </button>
                  @endauth
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <!-- Route Fare Overview Cards From MySQL -->
      <div>
        <h3 class="text-base font-bold text-slate-900 mb-3">Distance-Based Fares (NPR 6,000 – 10,000)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          @foreach ($routesSummary as $r)
            <a href="{{ url('/?origin=KTM&destination=' . $r->destination . '&date=' . $filters['date'] . '&pax=' . $filters['pax']) }}" class="bg-white border border-slate-200 hover:border-red-400 rounded-xl p-4 transition shadow-sm block">
              <div class="flex justify-between items-center">
                <span class="font-bold text-sm text-slate-900">KTM ↔ {{ $r->destination }}</span>
                <span class="text-xs text-slate-500">~{{ $r->distance_km }} km</span>
              </div>
              <p class="text-xs text-slate-500 mt-0.5">{{ $cities[$r->destination] ?? $r->destination }}</p>
              <p class="text-sm font-bold text-red-600 mt-2">From NPR {{ number_format($r->min_fare) }}</p>
            </a>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ==================== BASIC LOGIN & REGISTER (MYSQL USERS) ==================== -->
    <section id="section-auth" class="{{ $openAuth ? '' : 'hidden' }} max-w-md mx-auto">
      <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-5">
        @auth
          <div class="text-center space-y-3">
            <h2 class="text-lg font-bold text-slate-900">Signed In as {{ auth()->user()->name }}</h2>
            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ url('/logout') }}">
              @csrf
              <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 rounded-xl text-sm transition">
                Logout
              </button>
            </form>
          </div>
        @else
          <div class="grid grid-cols-2 bg-slate-100 p-1 rounded-xl text-sm font-semibold">
            <button type="button" id="auth-tab-login" onclick="switchAuthMode('login')" class="py-2 rounded-lg bg-white text-slate-900 shadow-sm transition">Login</button>
            <button type="button" id="auth-tab-register" onclick="switchAuthMode('register')" class="py-2 rounded-lg text-slate-600 transition">Register</button>
          </div>

          <!-- Login Form -->
          <form id="form-login" method="POST" action="{{ url('/login') }}" class="space-y-3">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Passenger Login</h2>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
              <input name="email" type="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
              <input name="password" type="password" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
              Login
            </button>
          </form>

          <!-- Register Form -->
          <form id="form-register" method="POST" action="{{ url('/register') }}" class="hidden space-y-3">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Create Passenger Account</h2>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name</label>
              <input name="name" type="text" value="{{ old('name') }}" placeholder="Kapil Adhikari" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
              <input name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
              <input name="password" type="password" placeholder="At least 6 characters" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
              Register
            </button>
          </form>
        @endauth
      </div>
    </section>

  </main>

  <footer class="bg-white border-t border-slate-200 py-4 px-4 text-center text-xs text-slate-500">
    {{ $appName }} • Laravel + MySQL Landing & Auth
  </footer>

  <script>
    function swapCities() {
      const o = document.getElementById('origin');
      const d = document.getElementById('destination');
      const tmp = o.value;
      o.value = d.value;
      d.value = tmp;
    }

    function switchSection(sec) {
      document.getElementById('section-landing').classList.toggle('hidden', sec !== 'landing');
      document.getElementById('section-auth').classList.toggle('hidden', sec !== 'auth');
      const btnLanding = document.getElementById('btn-landing');
      const btnAuth = document.getElementById('btn-auth');
      if (btnLanding && btnAuth) {
        btnLanding.className = sec === 'landing'
          ? 'px-4 py-2 rounded-xl text-sm font-semibold bg-red-600 text-white transition'
          : 'px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition';
        btnAuth.className = sec === 'auth'
          ? 'px-4 py-2 rounded-xl text-sm font-semibold bg-red-600 text-white transition'
          : 'px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition';
      }
    }

    function switchAuthMode(mode) {
      document.getElementById('form-login').classList.toggle('hidden', mode !== 'login');
      document.getElementById('form-register').classList.toggle('hidden', mode !== 'register');
      document.getElementById('auth-tab-login').className = mode === 'login'
        ? 'py-2 rounded-lg bg-white text-slate-900 shadow-sm transition'
        : 'py-2 rounded-lg text-slate-600 transition';
      document.getElementById('auth-tab-register').className = mode === 'register'
        ? 'py-2 rounded-lg bg-white text-slate-900 shadow-sm transition'
        : 'py-2 rounded-lg text-slate-600 transition';
    }
  </script>
</body>
</html>
