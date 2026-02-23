<?php

namespace Database\Seeders\User;

use App\Models\Organization\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'Motafa',
            'last_name'  => 'Rahimi',
            'username' => '0640000000',
            'phone'      => '09' . fake()->numerify('#########'),
            'address'    => fake()->address,
            'birth_date' => fake()->date(),
            'active_organization_id' => Organization::first()->id,
            'email'      => fake()->unique()->safeEmail,
            'email_verified_at' => now(),
            'password'   => Hash::make('password'), 
            'remember_token' => Str::random(10),
        ]);

        for ($i = 0; $i < 4; $i++) {

            User::create([
                'first_name' => fake()->firstName,
                'last_name'  => fake()->lastName,
                'username' => fake()->unique()->numerify('##########'), 
                'phone'      => '09' . fake()->numerify('#########'),
                'address'    => fake()->address,
                'birth_date' => fake()->date(),
                'active_organization_id' => 2,
                'email'      => fake()->unique()->safeEmail,
                'email_verified_at' => now(),
                'password'   => Hash::make('password'), 
                'remember_token' => Str::random(10),
            ]);
        }
    }
}
