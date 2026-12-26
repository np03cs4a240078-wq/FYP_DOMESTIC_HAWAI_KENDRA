@extends('passenger.layouts.app')

@section('title', 'My profile')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 max-w-5xl">
        <form method="POST" action="{{ route('profile.update') }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
            @csrf
            @method('PUT')
            <h2 class="font-bold text-slate-900"><i class="fa-solid fa-user-pen text-red-600 mr-1"></i> Personal details</h2>

            <div>
                <label for="name" class="block text-xs font-bold text-slate-500 uppercase mb-1">Full name</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="email" class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="phone" class="block text-xs font-bold text-slate-500 uppercase mb-1">Phone</label>
                <input id="phone" name="phone" type="tel" placeholder="98XXXXXXXX" value="{{ old('phone', $user->phone) }}"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
                <p class="text-xs text-slate-500 mt-1">Filled in for you when you book a flight.</p>
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-red-600 hover:bg-red-700 text-white transition shadow">
                Save details
            </button>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4 h-fit">
            @csrf
            @method('PUT')
            <h2 class="font-bold text-slate-900"><i class="fa-solid fa-key text-red-600 mr-1"></i> Change password</h2>

            <div>
                <label for="current_password" class="block text-xs font-bold text-slate-500 uppercase mb-1">Current password</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="password" class="block text-xs font-bold text-slate-500 uppercase mb-1">New password</label>
                <input id="password" name="password" type="password" required minlength="6" autocomplete="new-password"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase mb-1">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6" autocomplete="new-password"
                       class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-slate-800 hover:bg-slate-900 text-white transition">
                Change password
            </button>
        </form>
    </div>
@endsection
