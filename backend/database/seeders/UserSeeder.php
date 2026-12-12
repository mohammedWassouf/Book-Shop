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
            'phone_number' => '0996461385',
        ]);

        User::factory()->create([
            'name' => 'admin',
            'role' => 'admin',
            'phone_number' => '0912345678',
        ]);

        User::factory()->count(50)->create();
    }
}
