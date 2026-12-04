<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TerritorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $countries = [
            ['category' => 'A', 'name' => 'Nagy-Britannia',  'code' => 'GB', 'eu_only' => true],
            ['category' => 'A', 'name' => 'Skandinávia',     'code' => null, 'eu_only' => false],
            ['category' => 'B', 'name' => 'Norvégia',        'code' => 'NO', 'eu_only' => false],
            ['category' => 'B', 'name' => 'Spanyolország',   'code' => 'ES', 'eu_only' => false],
            ['category' => 'B', 'name' => 'Svédország',      'code' => 'SE', 'eu_only' => false],
            ['category' => 'B', 'name' => 'Svájc',           'code' => 'CH', 'eu_only' => true],
            ['category' => 'C', 'name' => 'Ausztria',        'code' => 'AT', 'eu_only' => false],
            ['category' => 'C', 'name' => 'Franciaország',   'code' => 'FR', 'eu_only' => false],
            ['category' => 'C', 'name' => 'Olaszország',     'code' => 'IT', 'eu_only' => false],
            ['category' => 'D', 'name' => 'Benelux',         'code' => null, 'eu_only' => false],
            ['category' => 'D', 'name' => 'Dánia',           'code' => 'DK', 'eu_only' => false],
            ['category' => 'D', 'name' => 'Finnország',      'code' => 'FI', 'eu_only' => false],
            ['category' => 'D', 'name' => 'Írország',        'code' => 'IE', 'eu_only' => false],
            ['category' => 'E', 'name' => 'Csehország',      'code' => 'CZ', 'eu_only' => false],
            ['category' => 'E', 'name' => 'Észtország',      'code' => 'EE', 'eu_only' => false],
            ['category' => 'E', 'name' => 'Görögország',     'code' => 'GR', 'eu_only' => false],
            ['category' => 'E', 'name' => 'Magyarország',    'code' => 'HU', 'eu_only' => false],
            ['category' => 'E', 'name' => 'Portugália',      'code' => 'PT', 'eu_only' => false],
            ['category' => 'E', 'name' => 'Románia',         'code' => 'RO', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Bulgária',        'code' => 'BG', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Észak-Macedónia', 'code' => 'MK', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Horvátország',    'code' => 'HR', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Lengyelország',   'code' => 'PL', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Lettország',      'code' => 'LV', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Litvánia',        'code' => 'LT', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Szerbia',         'code' => 'RS', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Szlovákia',       'code' => 'SK', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Szlovénia',       'code' => 'SI', 'eu_only' => false],
            ['category' => 'F', 'name' => 'Törökország',     'code' => 'TR', 'eu_only' => false],
            ['category' => 'G', 'name' => 'Németország',     'code' => 'DE', 'eu_only' => false],
        ];

        $rows = [
            [
                'name' => 'Globális bérlet',
                'slug' => 'global-pass',
                'is_global' => true,
                'price_category' => null,
                'description' => 'Rugalmas utazás Európa 33 országában, flexi és folyamatos bérletopciókkal.',
                'flag_path' => null,
                'image_path' => 'images/territories/global.jpg',
                'requires_european_residency' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($countries as $c) {
            $slug = Str::slug($c['name']);
            $rows[] = [
                'name' => $c['name'],
                'slug' => $slug,
                'is_global' => false,
                'price_category' => $c['category'],
                'description' => "Egyországos Interrail bérlet – {$c['name']} ({$c['category']} árkategória).",
                'flag_path' => $c['code'] ? "flags/{$c['code']}.svg" : null,
                'image_path' => "images/territories/{$slug}.jpg",
                'requires_european_residency' => $c['eu_only'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('territories')->upsert(
            $rows,
            ['slug'],
            ['name', 'is_global', 'price_category', 'description', 'flag_path', 'image_path', 'requires_european_residency', 'updated_at']
        );
    }
}