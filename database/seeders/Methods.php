<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Methods extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            ['id' => 1, 'type' => 'method', 'name' => 'Spinning', 'name_ka' => 'სპინინგი'],
            ['id' => 2, 'type' => 'method', 'name' => 'Baitcasting', 'name_ka' => 'ქასტინგი'],
            ['id' => 3, 'type' => 'method', 'name' => 'Float Fishing', 'name_ka' => 'ტივტივით თევზაობა'],
            ['id' => 4, 'type' => 'method', 'name' => 'Feeder Fishing', 'name_ka' => 'ფიდერი'],
            ['id' => 5, 'type' => 'method', 'name' => 'Bottom Fishing', 'name_ka' => 'ფსკერული (დომკა)'],
            ['id' => 9, 'type' => 'method', 'name' => 'Fly Fishing', 'name_ka' => 'მუშკით თევზაობა'],
            ['id' => 10, 'type' => 'method', 'name' => 'Ice Fishing', 'name_ka' => 'ყინულქვეშა თევზაობა'],
            ['id' => 11, 'type' => 'method', 'name' => 'Bow Fishing', 'name_ka' => 'ისრით თევზაობა'],
            ['id' => 12, 'type' => 'method', 'name' => 'Spearfishing', 'name_ka' => 'ყვინთვით თევზაობა'],

            ['id' => 14, 'type' => 'bait', 'name' => 'Earthworm', 'name_ka' => 'ჭია'],
            ['id' => 15, 'type' => 'bait', 'name' => 'Red Worm', 'name_ka' => 'წითელი ჭია'],
            ['id' => 16, 'type' => 'bait', 'name' => 'Maggot', 'name_ka' => 'მატლი'],
            ['id' => 17, 'type' => 'bait', 'name' => 'Bloodworm', 'name_ka' => 'სისხლის მატლი'],
            ['id' => 18, 'type' => 'bait', 'name' => 'Larva', 'name_ka' => 'ლარვა (აპარეში)'],
            ['id' => 19, 'type' => 'bait', 'name' => 'Shrimp', 'name_ka' => 'კრევეტი'],
            ['id' => 20, 'type' => 'bait', 'name' => 'Mollusk', 'name_ka' => 'მოლუსკი'],
            ['id' => 21, 'type' => 'bait', 'name' => 'Algae', 'name_ka' => 'ხავსი'],
            ['id' => 22, 'type' => 'bait', 'name' => 'Frog', 'name_ka' => 'ბაყაყი'],
            ['id' => 23, 'type' => 'bait', 'name' => 'Wheat', 'name_ka' => 'ხორბალი'],
            ['id' => 24, 'type' => 'bait', 'name' => 'Barley', 'name_ka' => 'ქერი'],
            ['id' => 25, 'type' => 'bait', 'name' => 'Pea', 'name_ka' => 'ბარდა'],
            ['id' => 26, 'type' => 'bait', 'name' => 'Bread', 'name_ka' => 'პური'],
            ['id' => 27, 'type' => 'bait', 'name' => 'Dough', 'name_ka' => 'ცომი'],
            ['id' => 28, 'type' => 'bait', 'name' => 'Tiger Nut', 'name_ka' => 'ტიგერნატი'],
            ['id' => 29, 'type' => 'bait', 'name' => 'Boilie', 'name_ka' => 'ბოილი'],
            ['id' => 30, 'type' => 'bait', 'name' => 'Pellet', 'name_ka' => 'პელეტი'],
            ['id' => 31, 'type' => 'bait', 'name' => 'Groundbait', 'name_ka' => 'კორმი'],
            ['id' => 32, 'type' => 'bait', 'name' => 'Wafter', 'name_ka' => 'ვაფტერი'],
            ['id' => 33, 'type' => 'bait', 'name' => 'Fish Chunk', 'name_ka' => 'თევზის ნაჭერი'],

            ['id' => 34, 'type' => 'lure', 'name' => 'Wobbler', 'name_ka' => 'ვობლერი'],
            ['id' => 35, 'type' => 'lure', 'name' => 'Minnow', 'name_ka' => 'მინოუ'],
            ['id' => 36, 'type' => 'lure', 'name' => 'Crankbait', 'name_ka' => 'კრენკი'],
            ['id' => 37, 'type' => 'lure', 'name' => 'Popper', 'name_ka' => 'პოპერი'],
            ['id' => 38, 'type' => 'lure', 'name' => 'Walker', 'name_ka' => 'უოკერი'],
            ['id' => 39, 'type' => 'lure', 'name' => 'Rattlin', 'name_ka' => 'რატლინი'],
            ['id' => 40, 'type' => 'lure', 'name' => 'Soft Shad', 'name_ka' => 'სილიკონის შადი'],
            ['id' => 41, 'type' => 'lure', 'name' => 'Twister', 'name_ka' => 'ტვისტერი'],
            ['id' => 42, 'type' => 'lure', 'name' => 'Soft Worm', 'name_ka' => 'ვორმი'],
            ['id' => 43, 'type' => 'lure', 'name' => 'Slug', 'name_ka' => 'სლაგი'],
            ['id' => 44, 'type' => 'lure', 'name' => 'Creature Bait', 'name_ka' => 'კრეიჩერი'],
            ['id' => 45, 'type' => 'lure', 'name' => 'Craw Bait', 'name_ka' => 'კრავი'],
            ['id' => 46, 'type' => 'lure', 'name' => 'Spinner', 'name_ka' => 'ბზრიალა'],
            ['id' => 47, 'type' => 'lure', 'name' => 'Spoon', 'name_ka' => 'კოლებალკა'],
            ['id' => 48, 'type' => 'lure', 'name' => 'Spinnerbait', 'name_ka' => 'სპინერბეითი'],
            ['id' => 49, 'type' => 'lure', 'name' => 'Chatterbait', 'name_ka' => 'ჩატერბეითი'],
            ['id' => 50, 'type' => 'lure', 'name' => 'Jig', 'name_ka' => 'ჯიგი'],

            ['id' => 51, 'type' => 'fly', 'name' => 'Dry Fly', 'name_ka' => 'მშრალი მუშკა'],
            ['id' => 52, 'type' => 'fly', 'name' => 'Wet Fly', 'name_ka' => 'სველი მუშკა'],
            ['id' => 53, 'type' => 'fly', 'name' => 'Nymph', 'name_ka' => 'ნიმფა'],
            ['id' => 54, 'type' => 'fly', 'name' => 'Streamer', 'name_ka' => 'სტრიმერი'],
            ['id' => 55, 'type' => 'fly', 'name' => 'Emerger', 'name_ka' => 'ემერჯერი'],
        ];

        foreach ($methods as $method) {
            \App\Models\Method::updateOrCreate([
                'id' => $method['id'],
            ], [
                'type' => $method['type'],
                'name' => $method['name'],
                'name_ka' => $method['name_ka'],
            ]);
        }
    }
}
