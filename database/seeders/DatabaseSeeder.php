<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            AddressDataSeeder::class,
            SettingSeeder::class,
            // ClientSeeder::class,
            // SiteSeeder::class,
            // SupervisorSeeder::class,
            // ProjectSeeder::class,
            // AttendanceSeeder::class,
        ]);
    }
}
