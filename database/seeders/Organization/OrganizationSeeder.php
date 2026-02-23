<?php

namespace Database\Seeders\Organization;

use App\Models\Organization\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::create([
            'name' => 'test organization',
            'phone' => '02100000000',
            'address' => 'ایران ، تهران',
        ]);

        Organization::create([
            'name' => 'test organization 2',
            'phone' => '02100000000',
            'address' => 'ایران ، تهران',
        ]);
    }
}
