<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PassDurationSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $durations = [
            // Flexi bérletek
            ['pass_type' => 'flexi', 'travel_days' => 1,  'validity_period_days' => 30, 'display_label' => '1 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 2,  'validity_period_days' => 30, 'display_label' => '2 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 3,  'validity_period_days' => 30, 'display_label' => '3 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 4,  'validity_period_days' => 30, 'display_label' => '4 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 5,  'validity_period_days' => 30, 'display_label' => '5 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 6,  'validity_period_days' => 30, 'display_label' => '6 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 7,  'validity_period_days' => 30, 'display_label' => '7 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 8,  'validity_period_days' => 30, 'display_label' => '8 nap 1 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 10, 'validity_period_days' => 60, 'display_label' => '10 nap 2 hónapon belül'],
            ['pass_type' => 'flexi', 'travel_days' => 15, 'validity_period_days' => 60, 'display_label' => '15 nap 2 hónapon belül'],

            // Folyamatos bérletek
            ['pass_type' => 'continuous', 'travel_days' => 15, 'validity_period_days' => 15, 'display_label' => '15 nap megszakítás nélkül'],
            ['pass_type' => 'continuous', 'travel_days' => 22, 'validity_period_days' => 22, 'display_label' => '22 nap megszakítás nélkül'],
            ['pass_type' => 'continuous', 'travel_days' => 30, 'validity_period_days' => 30, 'display_label' => '1 hónap megszakítás nélkül'],
            ['pass_type' => 'continuous', 'travel_days' => 60, 'validity_period_days' => 60, 'display_label' => '2 hónap megszakítás nélkül'],
            ['pass_type' => 'continuous', 'travel_days' => 90, 'validity_period_days' => 90, 'display_label' => '3 hónap megszakítás nélkül'],
        ];

        foreach ($durations as &$d) {
            $d['created_at'] = $now;
            $d['updated_at'] = $now;

            $exists = DB::table('pass_durations')
                ->where('pass_type', $d['pass_type'])
                ->where('travel_days', $d['travel_days'])
                ->where('validity_period_days', $d['validity_period_days'])
                ->exists();

            if (! $exists) {
                DB::table('pass_durations')->insert($d);
            }
        }
    }
}