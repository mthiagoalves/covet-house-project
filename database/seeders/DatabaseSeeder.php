<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            SubcategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            FinishSeeder::class,
            AmbianceSeeder::class,
            CatalogueSeeder::class,
            ProjectSeeder::class,
            ShowroomSeeder::class,
        ]);
    }
}
