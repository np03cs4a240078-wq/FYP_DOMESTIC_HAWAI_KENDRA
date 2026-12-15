<?php

namespace Database\Seeders;

use App\Models\Flight;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    /** Each sector from the Kathmandu hub: distance (km) and base fare (NPR). */
    private const SECTORS = [
        ['code' => 'BHR', 'km' => 95,  'fare' => 6000],
        ['code' => 'PKR', 'km' => 146, 'fare' => 6600],
        ['code' => 'BWA', 'km' => 205, 'fare' => 7300],
        ['code' => 'BIR', 'km' => 240, 'fare' => 7800],
        ['code' => 'BDP', 'km' => 295, 'fare' => 8500],
        ['code' => 'KEP', 'km' => 380, 'fare' => 9200],
        ['code' => 'DHI', 'km' => 515, 'fare' => 9800],
    ];

    private const AIRLINES = [
        ['name' => 'Buddha Air', 'prefix' => 'U4'],
        ['name' => 'Yeti Airlines', 'prefix' => 'YT'],
        ['name' => 'Shree Airlines', 'prefix' => 'SHA'],
    ];

    public function run(): void
    {
        // Clears existing flights so the seeder can be re-run safely.
        Flight::query()->delete();

        $hub = config('flights.hub');
        $min = config('flights.fare_range.min');
        $max = config('flights.fare_range.max');
        $now = now();
        $flightNumber = 300;
        $rows = [];

        foreach (self::SECTORS as $sector) {
            $legs = [
                [$hub, $sector['code'], '07:30', '08:15'],
                [$sector['code'], $hub, '11:15', '12:00'],
                [$hub, $sector['code'], '15:30', '16:15'],
            ];

            foreach ($legs as $index => [$origin, $destination, $departure, $arrival]) {
                $airline = self::AIRLINES[$index % count(self::AIRLINES)];

                $surcharge = match ($index) {
                    0 => 200,
                    2 => 150,
                    default => 0,
                };

                $seats = match ($index) {
                    0 => 4,
                    1 => 16,
                    default => 9,
                };

                $rows[] = [
                    'airline' => $airline['name'],
                    'flight_number' => $airline['prefix'].'-'.$flightNumber++,
                    'origin' => $origin,
                    'destination' => $destination,
                    'departure_time' => $departure,
                    'arrival_time' => $arrival,
                    'distance_km' => $sector['km'],
                    'base_fare_npr' => min($max, max($min, $sector['fare'] + $surcharge)),
                    'seats_available' => $seats,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        Flight::insert($rows);
    }
}
