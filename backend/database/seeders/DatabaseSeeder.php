<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AgeCategorySeeder::class,
            PassDurationSeeder::class,
            TerritorySeeder::class,
            PassSeeder::class,
        ]);
    }
}