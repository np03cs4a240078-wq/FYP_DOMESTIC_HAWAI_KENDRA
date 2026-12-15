<?php

namespace App\Http\Controllers;

use App\Services\FlightSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlightSearchController extends Controller
{
    public function __construct(private readonly FlightSearchService $search)
    {
    }

    public function index(Request $request): View
    {
        $filters = $this->search->filtersFrom($request);

        return view('flights.index', [
            'cities' => config('flights.cities'),
            'quickRoutes' => config('flights.quick_routes'),
            'maxPax' => config('flights.max_pax'),
            'filters' => $filters,
            'flights' => $this->search->search($filters['origin'], $filters['destination']),
            'routeSummaries' => $this->search->routeSummaries(),
        ]);
    }
}
