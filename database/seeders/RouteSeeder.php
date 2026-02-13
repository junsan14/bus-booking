<?php

namespace Database\Seeders;

use App\Models\Route;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'Kigali', 'Huye', 'Musanze', 'Rubavu', 'Rwamagana',
            'Rusizi', 'Nyagatare', 'Muhanga', 'Karongi', 'Gicumbi'
        ];

        $routes = [];

        foreach ($cities as $from) {
            foreach ($cities as $to) {
                if ($from !== $to) {
                    $routes[] = [
                        'from' => $from,
                        'to' => $to,
                    ];
                }
            }
        }

        shuffle($routes);

        foreach (array_slice($routes, 0, 20) as $route) {
            Route::create($route);
        }
    }
}
