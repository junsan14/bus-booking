<?php

namespace Database\Seeders;

use App\Models\Trip;
use App\Models\Route;
use App\Models\Bus;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $routes = Route::all();
        $buses = Bus::all();

        for ($i = 0; $i < 100; $i++) {

            $route = $routes->random();
            $bus = $buses->random();

            Trip::create([
                'route_id' => $route->id,
                'bus_id' => $bus->id,
                'travel_date' => now()->addDays(rand(0, 14)),
                'departure_time' => sprintf('%02d:00:00', rand(5, 20)),
                'price_rwf' => rand(2500, 7000),
                'booked_count' => rand(0, 10),
            ]);
        }
    }
}
