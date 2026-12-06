<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $origin = strtoupper($request->query('origin', 'KTM'));
    $destination = strtoupper($request->query('destination', 'PKR'));
    $date = $request->query('date', '2026-12-10');
    $pax = max(1, (int) $request->query('pax', 1));

    $flights = DB::table('flights')
        ->where('origin', $origin)
        ->where('destination', $destination)
        ->orderBy('departure_time')
        ->get();

    $routesSummary = DB::table('flights')
        ->select('origin', 'destination', 'distance_km', DB::raw('MIN(base_fare_npr) as min_fare'))
        ->where('origin', 'KTM')
        ->groupBy('origin', 'destination', 'distance_km')
        ->orderBy('distance_km')
        ->get();

    return view('hawai-kendra', [
        'appName' => 'Domestic Hawai Kendra',
        'flights' => $flights,
        'routesSummary' => $routesSummary,
        'filters' => [
            'origin' => $origin,
            'destination' => $destination,
            'date' => $date,
            'pax' => $pax,
        ],
    ]);
});

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect('/')->with('status', 'Registered and logged in as ' . $user->name . '.');
});

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect('/')->with('status', 'Welcome back, ' . Auth::user()->name . '!');
    }

    return back()
        ->withErrors(['email' => 'Invalid email or password.'])
        ->withInput($request->only('email'));
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/')->with('status', 'You have been logged out.');
});
