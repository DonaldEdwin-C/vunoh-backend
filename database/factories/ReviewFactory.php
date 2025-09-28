<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = \App\Models\Review::class;

    public function definition()
    {
        $request = \App\Models\Request::inRandomOrder()->first();
        return [
            'request_id' => $request->id ?? \App\Models\Request::factory(),
            'client_id' => $request->client_id ?? \App\Models\User::factory()->client(),
            'provider_id' => $request->listing->provider_id ?? \App\Models\User::factory()->provider(),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->sentence(),
        ];
    }
}
