<?php

namespace Database\Seeders;

use Database\Seeders\Organization\OrganizationSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\Permission\PermissionSeeder;
use Database\Seeders\User\UserSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call(OrganizationSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(PermissionSeeder::class);
    }
}
