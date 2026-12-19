<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Dummy development seeders cannot run in production.');
        }

        $this->call([
            StaffSeeder::class,
            CatalogSeeder::class,
            TableSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
