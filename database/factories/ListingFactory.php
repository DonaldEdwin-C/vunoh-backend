<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    protected $model = \App\Models\Listing::class;

    public function definition()
    {
        return [
            'provider_id' => \App\Models\User::factory()->provider(),
            'category_id' => \App\Models\Category::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->numberBetween(100, 1000),
            'status' => 'approved',
        ];
    }
}
