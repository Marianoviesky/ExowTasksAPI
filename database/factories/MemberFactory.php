<?php

namespace Database\Factories;

use Faker\Provider\ar_EG\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name'=>fake()->firstName(),
            'last_name'=>fake()->lastName(),
            'email'=>fake()->safeEmail(),
            'password'=>Hash::make('password'), // on hash le password
            'role'=>fake()->randomElement(['manager','developer','designer','tester']),
        ];
    }
}
