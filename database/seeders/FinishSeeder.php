<?php

namespace Database\Seeders;

use App\Models\Finish;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class FinishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lista de acabamentos base para criar
        $finishesList = [
            'Standard',
            'Walnut Wood',
            'Oak Wood',
            'Polished Brass',
            'Brushed Brass',
            'Copper',
            'Nero Marquina Marble',
            'Carrara Marble',
            'Gold Plated',
            'Black',
            'White',
            'Beauty Green',
            'Paris Pink',
            'Paris Light Grey',
            'Paris Light Blue',
            'Milk Velvet',
            'Venus Yellow',
            'Venus Lilac',
            'Paris Cream',
            'Paris Mouse'
        ];

        $createdFinishes = [];

        foreach ($finishesList as $finishName) {
            $createdFinishes[] = Finish::firstOrCreate(
                ['slug' => Str::slug($finishName)], 
                [
                    'name' => $finishName,
                    'visible' => true
                ]
            );
        }

        $demoProduct = Product::where('slug', 'pixel-cabinet')->first();
        if ($demoProduct) {
            $finishSlugs = [
                'standard', 'walnut-wood', 'oak-wood', 'polished-brass', 'brushed-brass',
                'copper', 'nero-marquina-marble', 'carrara-marble', 'gold-plated', 'black', 'white',
            ];

            $finishIds = Finish::whereIn('slug', $finishSlugs)->pluck('finishes.id');
            $demoProduct->finishes()->syncWithoutDetaching($finishIds);
        }
    }
}
