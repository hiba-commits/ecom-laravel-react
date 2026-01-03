<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\categorymodel;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 10; $i++) {
            categorymodel::create([
                'name' => $faker->name(),
                'description' => $faker->text(300),
            ]);
        }
    }
}
