<?php

namespace App\Services;

use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FlightSearchService
{
    /**
     * Read the search filters from the query string.
     * Invalid values fall back to the configured defaults.
     *
     * @return array{origin: string, destination: string, date: string, pax: int}
     */
    public function filtersFrom(Request $request): array
    {
        $cities = array_keys(config('flights.cities'));
        $defaults = config('flights.defaults');

        $origin = strtoupper((string) $request->query('origin', $defaults['origin']));
        $destination = strtoupper((string) $request->query('destination', $defaults['destination']));

        return [
            'origin' => in_array($origin, $cities, true) ? $origin : $defaults['origin'],
            'destination' => in_array($destination, $cities, true) ? $destination : $defaults['destination'],
            'date' => $this->dateFrom($request),
            'pax' => $this->paxFrom($request),
        ];
    }

    public function search(string $origin, string $destination): Collection
    {
        return Flight::query()
            ->between($origin, $destination)
            ->orderBy('departure_time')
            ->get();
    }

    public function routeSummaries(): Collection
    {
        return Flight::query()
            ->select('origin', 'destination', 'distance_km', DB::raw('MIN(base_fare_npr) as min_fare'))
            ->where('origin', config('flights.hub'))
            ->groupBy('origin', 'destination', 'distance_km')
            ->orderBy('distance_km')
            ->get();
    }

    private function dateFrom(Request $request): string
    {
        $date = (string) $request->query('date', '');

        return Carbon::canBeCreatedFromFormat($date, 'Y-m-d')
            ? $date
            : now()->toDateString();
    }

    private function paxFrom(Request $request): int
    {
        $pax = (int) $request->query('pax', 1);

        return min(max($pax, 1), (int) config('flights.max_pax'));
    }
}
