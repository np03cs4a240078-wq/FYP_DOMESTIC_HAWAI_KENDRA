<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Flights with this many seats or fewer are flagged as "low seats". */
    private const LOW_SEATS = 5;

    public function __invoke(): View
    {
        $stats = [
            'flights' => Flight::count(),
            'routes' => DB::query()
                ->fromSub(Flight::query()->select('origin', 'destination')->distinct(), 'routes')
                ->count(),
            'seats' => (int) Flight::sum('seats_available'),
            'avg_fare' => (int) round((float) Flight::avg('base_fare_npr')),
            'passengers' => User::where('is_admin', false)->count(),
            'admins' => User::where('is_admin', true)->count(),
        ];

        $airlines = Flight::query()
            ->select('airline', DB::raw('COUNT(*) as flights'), DB::raw('SUM(seats_available) as seats'))
            ->groupBy('airline')
            ->orderByDesc('flights')
            ->get();

        $routes = Flight::query()
            ->select(
                'origin',
                'destination',
                DB::raw('COUNT(*) as flights'),
                DB::raw('MIN(base_fare_npr) as min_fare'),
                DB::raw('MAX(base_fare_npr) as max_fare'),
                DB::raw('SUM(seats_available) as seats'),
            )
            ->groupBy('origin', 'destination')
            ->orderBy('origin')
            ->orderBy('destination')
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'airlines' => $airlines,
            'routes' => $routes,
            'lowSeatFlights' => Flight::where('seats_available', '<=', self::LOW_SEATS)
                ->orderBy('seats_available')
                ->orderBy('departure_time')
                ->limit(6)
                ->get(),
            'lowSeats' => self::LOW_SEATS,
            'recentUsers' => User::latest()->limit(5)->get(),
            'cities' => config('flights.cities'),
        ]);
    }
}
