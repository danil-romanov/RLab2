<?php

namespace Database\Seeders;

use App\Models\{Client, Car};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Client::exists() || Car::exists()) return;
        DB::transaction(function () {
            foreach (['Мария Белова','Роман Лебедев','Анна Орлова','Денис Ким','Вера Зайцева','Павел Власов'] as $i => $name) {
                $buyers[] = Client::create(['name' => $name, 'email' => 'driver'.($i+1).'@example.org']);
            }
            foreach (['Kia K5'=>2800000, 'Mazda CX-5'=>3400000, 'Audi A6'=>6200000,
                      'Volvo XC90'=>8100000, 'Nissan GT-R'=>15400000, 'Lexus ES'=>5100000] as $name => $price) {
                $models[] = Car::create(compact('name','price'))->id;
            }
            foreach ([[0,[0,1]], [1,[4]], [2,[2,3]], [0,[5]], [3,[1]], [2,[0]], [4,[5,0]], [0,[2]]] as [$buyer,$items]) {
                $order = $buyers[$buyer]->orders()->create();
                $order->cars()->attach(array_map(fn ($i) => $models[$i], $items));
            }
        });
    }
}
