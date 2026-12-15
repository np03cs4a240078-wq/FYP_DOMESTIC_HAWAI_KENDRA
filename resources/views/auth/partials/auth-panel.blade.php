<div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-5">
    @auth
        <div class="text-center space-y-3">
            <h2 class="text-lg font-bold text-slate-900">Signed In as {{ auth()->user()->name }}</h2>
            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 rounded-xl text-sm transition">
                    Logout
                </button>
            </form>
        </div>
    @else
        <div class="grid grid-cols-2 bg-slate-100 p-1 rounded-xl text-sm font-semibold">
            <button type="button" id="auth-tab-login" onclick="switchAuthMode('login')"
                    class="py-2 rounded-lg bg-white text-slate-900 shadow-sm transition">Login</button>
            <button type="button" id="auth-tab-register" onclick="switchAuthMode('register')"
                    class="py-2 rounded-lg text-slate-600 transition">Register</button>
        </div>

        <form id="form-login" method="POST" action="{{ route('auth.login') }}" class="space-y-3">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Passenger Login</h2>
            <div>
                <label for="login-email" class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                <input id="login-email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="login-password" class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
                <input id="login-password" name="password" type="password" required
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                Login
            </button>
        </form>

        <form id="form-register" method="POST" action="{{ route('auth.register') }}" class="hidden space-y-3">
            @csrf
            <h2 class="text-lg font-bold text-slate-900">Create Passenger Account</h2>
            <div>
                <label for="register-name" class="block text-xs font-semibold text-slate-600 mb-1">Full Name</label>
                <input id="register-name" name="name" type="text" value="{{ old('name') }}" placeholder="Kapil Adhikari" required
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="register-email" class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                <input id="register-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="register-password" class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
                <input id="register-password" name="password" type="password" placeholder="At least 6 characters" required
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                Register
            </button>
        </form>
    @endauth
</div>
