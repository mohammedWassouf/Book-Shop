<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'main admin',
            'role' => 'main_admin',
            'phone_number' => '0911111111',
            'password' => '123123123'
        ]);

        User::factory()->create([
            'name' => 'admin',
            'role' => 'admin',
            'phone_number' => '0922222222',
            'password' => '123123123'
        ]);

        User::factory()->create([
            'name' => 'user',
            'role' => 'user',
            'phone_number' => '0933333333',
            'password' => '123123123'
        ]);

        User::factory()->count(50)->create();
    }
}
