<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' =>  User::factory(),
            'address' => fake()->randomElement(['Hama', 'Damascus', 'Tartous', 'Latakkia', 'Homs', 'Daraa', 'Swedaa', 'Raqqa', 'Aleppo', 'Der_Ezzor', 'Al_Hasaka', 'Idleb', 'Qunaitera']),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'avatar' => fake()->imageUrl()
        ];
    }
}
