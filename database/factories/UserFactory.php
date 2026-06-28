<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username'      => fake()->unique()->userName(),
            'password_hash' => Hash::make('password'),
            'display_name'  => fake()->firstName(),
            'timezone'      => 'Asia/Jakarta',
        ];
    }
}
