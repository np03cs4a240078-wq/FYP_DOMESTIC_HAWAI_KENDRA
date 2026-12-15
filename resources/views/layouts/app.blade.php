<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('flights.name') }} — Domestic Flights Nepal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

    @include('layouts.partials.navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6 space-y-4">
        @include('layouts.partials.alerts')

        @yield('content')
    </main>

    <script src="{{ asset('js/flight-search.js') }}"></script>
</body>
</html>
