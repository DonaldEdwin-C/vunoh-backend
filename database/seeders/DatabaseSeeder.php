<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\Request;
use App\Models\Review;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@vunoh.com',
        ]);

        $clients = User::factory()->count(5)->client()->create();
        $providers = User::factory()->count(5)->provider()->create();

        // Categories
        $categories = Category::factory()->count(5)->create([
            'name' => 'Real Estate',
        ]);

        // Listings
        $listings = Listing::factory()->count(10)->make()->each(function($listing) use($providers, $categories) {
            $listing->provider_id = $providers->random()->id;
            $listing->category_id = $categories->random()->id;
            $listing->save();

            // Listing images
            ListingImage::factory()->count(3)->create(['listing_id' => $listing->id]);
        });

        // Requests
        $listings->each(function($listing) use($clients) {
            Request::factory()->count(2)->create([
                'listing_id' => $listing->id,
                'client_id' => $clients->random()->id,
                'status' => 'completed',
            ]);
        });

        // Reviews for completed requests
        \App\Models\Request::where('status','completed')->each(function($request){
            Review::factory()->create([
                'request_id' => $request->id,
                'client_id' => $request->client_id,
                'provider_id' => $request->listing->provider_id,
            ]);
        });
    }
}
