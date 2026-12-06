<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            ['code' => 'BHR', 'km' => 95,  'fare' => 6000],
            ['code' => 'PKR', 'km' => 146, 'fare' => 6600],
            ['code' => 'BWA', 'km' => 205, 'fare' => 7300],
            ['code' => 'BIR', 'km' => 240, 'fare' => 7800],
            ['code' => 'BDP', 'km' => 295, 'fare' => 8500],
            ['code' => 'KEP', 'km' => 380, 'fare' => 9200],
            ['code' => 'DHI', 'km' => 515, 'fare' => 9800],
        ];

        $airlines = [
            ['name' => 'Buddha Air', 'prefix' => 'U4'],
            ['name' => 'Yeti Airlines', 'prefix' => 'YT'],
            ['name' => 'Shree Airlines', 'prefix' => 'SHA'],
        ];

        $rows = [];
        $num = 300;

        foreach ($sectors as $s) {
            $pairs = [
                ['KTM', $s['code'], '07:30', '08:15'],
                [$s['code'], 'KTM', '11:15', '12:00'],
                ['KTM', $s['code'], '15:30', '16:15'],
            ];

            foreach ($pairs as $i => $p) {
                $al = $airlines[$i % count($airlines)];
                $fare = min(10000, max(6000, $s['fare'] + ($i === 0 ? 200 : ($i === 2 ? 150 : 0))));
                $rows[] = [
                    'airline' => $al['name'],
                    'flight_number' => $al['prefix'] . '-' . ($num++),
                    'origin' => $p[0],
                    'destination' => $p[1],
                    'departure_time' => $p[2],
                    'arrival_time' => $p[3],
                    'distance_km' => $s['km'],
                    'base_fare_npr' => $fare,
                    'seats_available' => $i === 0 ? 4 : ($i === 1 ? 16 : 9),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('flights')->insert($rows);
    }
}
