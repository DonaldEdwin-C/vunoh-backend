<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RequestFactory extends Factory
{
    protected $model = \App\Models\Request::class;

    public function definition()
    {
        $listing = \App\Models\Listing::inRandomOrder()->first();
        return [
            'client_id' => \App\Models\User::factory()->client(),
            'listing_id' => $listing->id ?? \App\Models\Listing::factory(),
            'status' => 'pending',
            'delivery_date' => $this->faker->dateTimeBetween('+1 week', '+1 month'),
            'price_offered' => $listing->price ?? 100,
        ];
    }
}
