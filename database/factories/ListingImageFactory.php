<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ListingImageFactory extends Factory
{
    protected $model = \App\Models\ListingImage::class;

    public function definition()
    {
        return [
            'listing_id' => \App\Models\Listing::factory(),
            'image_url' => 'https://picsum.photos/600/400?random=' . $this->faker->numberBetween(1, 100),
        ];
    }
}
