<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vendor>
 */
class VendorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'password', // will be hashed via model mutator
            'phone' => $this->faker->optional()->phoneNumber(),
            'profile_image' => null,
            'status' => $this->faker->randomElement(['active', 'inactive', 'banned']),
        ];
    }
}
