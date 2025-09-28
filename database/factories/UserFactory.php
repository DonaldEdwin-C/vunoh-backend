<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = \App\Models\User::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'role' => 'client', // default, can override
            'phone_number' => $this->faker->phoneNumber(),
            'profile_image' => null,
            'password' => 'password', // Laravel will hash automatically
            'email_verified_at' => now(),
        ];
    }

    public function client() { return $this->state(fn() => ['role' => 'client']); }
    public function provider() { return $this->state(fn() => ['role' => 'provider']); }
    public function admin() { return $this->state(fn() => ['role' => 'admin']); }
}
