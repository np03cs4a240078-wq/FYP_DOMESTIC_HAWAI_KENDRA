<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login · {{ config('flights.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm space-y-6">
        <div class="text-center space-y-3">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-red-600 text-white flex items-center justify-center text-2xl shadow-lg">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white">
                Domestic <span class="text-red-500">Hawai Kendra</span>
            </h1>
            <p class="text-sm text-slate-400">Administrator sign in</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}" class="bg-white rounded-2xl p-6 shadow-xl space-y-4">
            @csrf

            @include('layouts.partials.alerts')

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-600 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-500" />
            </div>
            <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500" />
                Remember me
            </label>
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl text-sm transition">
                <i class="fa-solid fa-right-to-bracket mr-1"></i> Sign in
            </button>
        </form>

        <p class="text-center text-xs text-slate-500">
            <a href="{{ route('flights.index') }}" class="hover:text-slate-300"><i class="fa-solid fa-arrow-left mr-1"></i> Back to flight search</a>
        </p>
    </div>
</body>
</html>
