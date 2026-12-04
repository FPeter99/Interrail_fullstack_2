<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgeCategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            ['code' => 'youth',  'name' => 'Ifjúsági (28 év alatt)', 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'adult',  'name' => 'Felnőtt',                'created_at' => $now, 'updated_at' => $now],
            ['code' => 'senior', 'name' => 'Senior (60 év felett)',  'created_at' => $now, 'updated_at' => $now],
            ['code' => 'twin',   'name' => 'Kétszemélyes (Twin)',    'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('age_categories')->upsert($categories, ['code'], ['name', 'updated_at']);
    }
}