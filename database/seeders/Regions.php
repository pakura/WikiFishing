<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Regions extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            '1' => 'სამეგრელო-ზემო სვანეთი',
            '2' => 'კახეთი',
            '3' => 'ქვემო ქართლი',
            '4' => 'მცხეთა-მთიანეთი',
            '5' => 'აფხაზეთი',
            '6' => 'შიდა ქართლი',
            '7' => 'სამცხე-ჯავახეთი',
            '8' => 'იმერეთი',
            '9' => 'გურია',
            '10' => 'რაჭა-ლეჩხუმი და ქვემო სვანეთი',
            '11' => 'თბილისი',
            '12' => 'აჭარა',
        ];

        foreach ($regions as $id => $region) {
            Region::updateOrCreate([
                'id' => $id,
            ],[
                'name' => $region,
            ]);
        }
    }
}
