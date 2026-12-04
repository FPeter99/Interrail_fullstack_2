<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PassSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $ageMap = DB::table('age_categories')->pluck('id', 'code');
        $territories = DB::table('territories')->get();
        $globalTerritory = $territories->firstWhere('is_global', true);
        $byCategory = $territories->where('is_global', false)->groupBy('price_category');

        $durations = DB::table('pass_durations')->get()->keyBy(function ($d) {
            return "{$d->pass_type}:{$d->travel_days}:{$d->validity_period_days}";
        });

        // [category, type, days, validity_days, [age_code, class, price]]
        $priceRows = [
            // GLOBAL - FLEX
            ['global', 'flexi', 4, 30, [['adult','1st',367],['senior','1st',330],['youth','1st',275],['adult','2nd',283],['senior','2nd',255],['youth','2nd',212]]],
            ['global', 'flexi', 5, 30, [['adult','1st',413],['senior','1st',371],['youth','1st',309],['adult','2nd',318],['senior','2nd',286],['youth','2nd',239]]],
            ['global', 'flexi', 7, 30, [['adult','1st',495],['senior','1st',445],['youth','1st',371],['adult','2nd',381],['senior','2nd',343],['youth','2nd',286]]],
            ['global', 'flexi', 10, 60, [['adult','1st',581],['senior','1st',522],['youth','1st',435],['adult','2nd',447],['senior','2nd',402],['youth','2nd',335]]],
            ['global', 'flexi', 15, 60, [['adult','1st',718],['senior','1st',646],['youth','1st',538],['adult','2nd',553],['senior','2nd',498],['youth','2nd',415]]],

            // GLOBAL - CONTINUOUS
            ['global', 'continuous', 15, 15, [['adult','1st',618],['senior','1st',556],['youth','1st',463],['adult','2nd',476],['senior','2nd',428],['youth','2nd',357]]],
            ['global', 'continuous', 22, 22, [['adult','1st',761],['senior','1st',684],['youth','1st',570],['adult','2nd',586],['senior','2nd',527],['youth','2nd',440]]],
            ['global', 'continuous', 30, 30, [['adult','1st',904],['senior','1st',813],['youth','1st',678],['adult','2nd',696],['senior','2nd',626],['youth','2nd',522]]],
            ['global', 'continuous', 60, 60, [['adult','1st',1073],['senior','1st',965],['youth','1st',804],['adult','2nd',826],['senior','2nd',743],['youth','2nd',620]]],
            ['global', 'continuous', 90, 90, [['adult','1st',1242],['senior','1st',1117],['youth','1st',931],['adult','2nd',956],['senior','2nd',860],['youth','2nd',717]]],

            // CATEGORY A
            ['A', 'flexi', 3, 30, [['adult','1st',283],['senior','1st',254],['youth','1st',212],['adult','2nd',218],['senior','2nd',196],['youth','2nd',164]]],
            ['A', 'flexi', 4, 30, [['adult','1st',321],['senior','1st',288],['youth','1st',240],['adult','2nd',247],['senior','2nd',222],['youth','2nd',185]]],
            ['A', 'flexi', 5, 30, [['adult','1st',354],['senior','1st',318],['youth','1st',265],['adult','2nd',273],['senior','2nd',246],['youth','2nd',205]]],
            ['A', 'flexi', 6, 30, [['adult','1st',386],['senior','1st',347],['youth','1st',289],['adult','2nd',297],['senior','2nd',268],['youth','2nd',223]]],
            ['A', 'flexi', 8, 30, [['adult','1st',438],['senior','1st',394],['youth','1st',328],['adult','2nd',337],['senior','2nd',302],['youth','2nd',253]]],

            // CATEGORY B
            ['B', 'flexi', 3, 30, [['adult','1st',250],['senior','1st',225],['youth','1st',187],['adult','2nd',193],['senior','2nd',174],['youth','2nd',145]]],
            ['B', 'flexi', 4, 30, [['adult','1st',289],['senior','1st',260],['youth','1st',216],['adult','2nd',223],['senior','2nd',201],['youth','2nd',167]]],
            ['B', 'flexi', 5, 30, [['adult','1st',325],['senior','1st',292],['youth','1st',243],['adult','2nd',250],['senior','2nd',226],['youth','2nd',188]]],
            ['B', 'flexi', 6, 30, [['adult','1st',356],['senior','1st',320],['youth','1st',267],['adult','2nd',274],['senior','2nd',247],['youth','2nd',206]]],
            ['B', 'flexi', 8, 30, [['adult','1st',413],['senior','1st',371],['youth','1st',309],['adult','2nd',318],['senior','2nd',287],['youth','2nd',239]]],

            // CATEGORY C
            ['C', 'flexi', 3, 30, [['adult','1st',214],['senior','1st',192],['youth','1st',160],['adult','2nd',165],['senior','2nd',149],['youth','2nd',124]]],
            ['C', 'flexi', 4, 30, [['adult','1st',254],['senior','1st',228],['youth','1st',190],['adult','2nd',196],['senior','2nd',177],['youth','2nd',147]]],
            ['C', 'flexi', 5, 30, [['adult','1st',289],['senior','1st',260],['youth','1st',216],['adult','2nd',223],['senior','2nd',201],['youth','2nd',167]]],
            ['C', 'flexi', 6, 30, [['adult','1st',321],['senior','1st',288],['youth','1st',240],['adult','2nd',247],['senior','2nd',222],['youth','2nd',185]]],
            ['C', 'flexi', 8, 30, [['adult','1st',379],['senior','1st',341],['youth','1st',284],['adult','2nd',292],['senior','2nd',263],['youth','2nd',219]]],
            ['C', 'flexi', 1, 30, [['adult','1st',113],['senior','1st',101],['youth','1st',84],['adult','2nd',87],['senior','2nd',78],['youth','2nd',65]]],
            ['C', 'flexi', 2, 30, [['adult','1st',171],['senior','1st',153],['youth','1st',128],['adult','2nd',132],['senior','2nd',118],['youth','2nd',99]]],
            ['C', 'flexi', 7, 30, [['adult','1st',351],['senior','1st',315],['youth','1st',263],['adult','2nd',270],['senior','2nd',243],['youth','2nd',203]]],

            // CATEGORY D
            ['D', 'flexi', 3, 30, [['adult','1st',178],['senior','1st',160],['youth','1st',133],['adult','2nd',137],['senior','2nd',123],['youth','2nd',103]]],
            ['D', 'flexi', 4, 30, [['adult','1st',214],['senior','1st',192],['youth','1st',160],['adult','2nd',165],['senior','2nd',149],['youth','2nd',124]]],
            ['D', 'flexi', 5, 30, [['adult','1st',248],['senior','1st',223],['youth','1st',186],['adult','2nd',191],['senior','2nd',173],['youth','2nd',143]]],
            ['D', 'flexi', 6, 30, [['adult','1st',280],['senior','1st',252],['youth','1st',210],['adult','2nd',216],['senior','2nd',194],['youth','2nd',162]]],
            ['D', 'flexi', 8, 30, [['adult','1st',336],['senior','1st',302],['youth','1st',252],['adult','2nd',259],['senior','2nd',233],['youth','2nd',194]]],

            // CATEGORY E
            ['E', 'flexi', 3, 30, [['adult','1st',136],['senior','1st',122],['youth','1st',102],['adult','2nd',105],['senior','2nd',94],['youth','2nd',79]]],
            ['E', 'flexi', 4, 30, [['adult','1st',167],['senior','1st',150],['youth','1st',125],['adult','2nd',129],['senior','2nd',117],['youth','2nd',97]]],
            ['E', 'flexi', 5, 30, [['adult','1st',197],['senior','1st',177],['youth','1st',147],['adult','2nd',152],['senior','2nd',137],['youth','2nd',114]]],
            ['E', 'flexi', 6, 30, [['adult','1st',227],['senior','1st',204],['youth','1st',170],['adult','2nd',175],['senior','2nd',158],['youth','2nd',131]]],
            ['E', 'flexi', 8, 30, [['adult','1st',280],['senior','1st',252],['youth','1st',210],['adult','2nd',216],['senior','2nd',194],['youth','2nd',162]]],

            // CATEGORY F
            ['F', 'flexi', 3, 30, [['adult','1st',87],['senior','1st',78],['youth','1st',65],['adult','2nd',67],['senior','2nd',60],['youth','2nd',50]]],
            ['F', 'flexi', 4, 30, [['adult','1st',109],['senior','1st',98],['youth','1st',81],['adult','2nd',84],['senior','2nd',76],['youth','2nd',63]]],
            ['F', 'flexi', 5, 30, [['adult','1st',130],['senior','1st',117],['youth','1st',97],['adult','2nd',100],['senior','2nd',91],['youth','2nd',75]]],
            ['F', 'flexi', 6, 30, [['adult','1st',153],['senior','1st',137],['youth','1st',114],['adult','2nd',118],['senior','2nd',107],['youth','2nd',89]]],
            ['F', 'flexi', 8, 30, [['adult','1st',195],['senior','1st',175],['youth','1st',146],['adult','2nd',150],['senior','2nd',135],['youth','2nd',113]]],

            // CATEGORY G (Németország - Twin bérlettel, Senior nélkül)
            ['G', 'flexi', 3, 30, [['adult','1st',299],['youth','1st',224],['adult','2nd',223],['youth','2nd',167],['twin','1st',508],['twin','2nd',380]]],
            ['G', 'flexi', 4, 30, [['adult','1st',339],['youth','1st',254],['adult','2nd',254],['youth','2nd',191],['twin','1st',576],['twin','2nd',432]]],
            ['G', 'flexi', 5, 30, [['adult','1st',375],['youth','1st',281],['adult','2nd',281],['youth','2nd',211],['twin','1st',638],['twin','2nd',478]]],
            ['G', 'flexi', 7, 30, [['adult','1st',436],['youth','1st',327],['adult','2nd',326],['youth','2nd',245],['twin','1st',742],['twin','2nd',554]]],
            ['G', 'flexi', 10, 30, [['adult','1st',509],['youth','1st',382],['adult','2nd',407],['youth','2nd',305],['twin','1st',866],['twin','2nd',692]]],
            ['G', 'flexi', 15, 30, [['adult','1st',649],['youth','1st',487],['adult','2nd',507],['youth','2nd',380],['twin','1st',1102],['twin','2nd',862]]],
        ];

        $rows = [];

        foreach ($priceRows as [$category, $type, $days, $validityDays, $variants]) {
            $duration = $durations["{$type}:{$days}:{$validityDays}"] ?? null;
            if (! $duration) {
                continue;
            }

            $targetTerritories = $category === 'global'
                ? collect([$globalTerritory])->filter()
                : ($byCategory[$category] ?? collect());

            foreach ($targetTerritories as $territory) {
                foreach ($variants as [$ageCode, $travelClass, $price]) {
                    $ageId = $ageMap[$ageCode] ?? null;
                    if (! $ageId || $price === null) {
                        continue;
                    }

                    $rows[] = [
                        'territory_id' => $territory->id,
                        'pass_duration_id' => $duration->id,
                        'age_category_id' => $ageId,
                        'travel_class' => $travelClass,
                        'price_eur' => $price,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('passes')->upsert(
                $chunk,
                ['territory_id', 'pass_duration_id', 'age_category_id', 'travel_class'],
                ['price_eur', 'updated_at']
            );
        }
    }
}