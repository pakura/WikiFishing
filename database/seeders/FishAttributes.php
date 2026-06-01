<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FishAttributes extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            '1' => 'მშვიდობიანი',
            '2' => 'მტაცებელი',
            '3' => 'ფსკერული',
            '3' => 'შუა დონე',
            '4' => 'ზედაპირი',
            '5' => 'სპორტული',
            '6' => 'კომერციული',
            '7' => 'ენდემური',
            '8' => 'ინვაზიური',
        ];

        foreach ($attributes as $id => $attribute) {
            \App\Models\FishAttribute::updateOrCreate([
                'id' => $id,
            ],[
                'name' => $attribute,
            ]);
        }
    }
}
