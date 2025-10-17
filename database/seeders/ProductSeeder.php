<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');
        foreach (range(1, 20) as $index) {
            DB::table('products')->insert([
                'name' => $faker->sentence(3),
                'code' => $faker->unique()->ean13,
                'price' => $faker->randomFloat(2, 10000, 500000),
                'stock' => $faker->numberBetween(0, 200),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
