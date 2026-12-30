<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DefaultImageSeeder::class,
            SiteSettingsSeeder::class,
            SectionSeeder::class,
            ButtonSeeder::class,
            MenuSeeder::class,
            ServiceSeeder::class,
            ProcessStepSeeder::class,
            PostSeeder::class,
            PageSeeder::class,
            RegulationSeeder::class,
            AdminSeeder::class,
            DemoMemberSeeder::class,
        ]);
    }
}
