<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\Request as ServiceRequest;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    // Get all listings for the logged-in provider
    public function index(Request $request)
    {
        $user = $request->user();

        $listings = Listing::with(['category', 'images'])
            ->where('provider_id', $user->id)
            ->get();

        // prepend full URL to images
        $listings->each(function ($listing) {
            $listing->images->transform(function ($img) {
                $img->image_url = url("storage/{$img->image_url}");

                return $img;
            });
        });

        return response()->json($listings);
    }

    // Add a new listing
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $listing = Listing::create([
            'provider_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_url' => $path,
                ]);
            }
        }

        return response()->json($listing->load('images'));
    }

    // Update a listing
    public function update(Request $request, Listing $listing)
    {
        $user = $request->user();
        if ($listing->provider_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $listing->update($request->only('title', 'description', 'price', 'category_id'));

        // Handle additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_url' => $path,
                ]);
            }
        }

        $listing->load('images');

        // prepend full URL
        $listing->images->transform(fn ($img) => $img->image_url = url("storage/{$img->image_url}"));

        return response()->json($listing);
    }

    // Delete a listing
    public function destroy(Listing $listing, Request $request)
    {
        $user = $request->user();
        if ($listing->provider_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $listing->delete();

        return response()->json(['message' => 'Listing deleted']);
    }

    // Get client requests for this provider
    public function requests(Request $request)
    {
        $user = $request->user();

        $requests = ServiceRequest::with(['client', 'listing'])
            ->whereHas('listing', fn ($q) => $q->where('provider_id', $user->id))
            ->get();

        return response()->json($requests);
    }

public function approved()
{
    $listings = Listing::with(['provider', 'category', 'images'])->where('status', 'approved')->get();

    // Prepend full URL for each image
    $listings->each(function ($listing) {
        $listing->images->each(function ($image) {
            $image->image_url = asset('storage/' . $image->image_url);
        });
    });

    return $listings;
}


    // Accept or reject a client request
    public function respondRequest(Request $request, ServiceRequest $serviceRequest)
    {
        $user = $request->user();

        if ($serviceRequest->listing->provider_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:accepted,rejected',
            'counter_note' => 'nullable|string',
            'price_offered' => 'nullable|numeric',
        ]);

        $serviceRequest->update($request->only('status', 'counter_note', 'price_offered'));

        return response()->json($serviceRequest->load(['client', 'listing']));
    }
}
