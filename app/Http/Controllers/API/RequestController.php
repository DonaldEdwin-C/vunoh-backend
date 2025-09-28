<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Request as ServiceRequest;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'client') {
            return $user->requests()->with('listing')->get();
        }

        if ($user->role === 'provider') {
            return ServiceRequest::whereHas('listing', fn($q) =>
                $q->where('provider_id', $user->id)
            )->with('client', 'listing')->get();
        }

        return response()->json([], 403);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'listing_id'    => 'required|exists:listings,id',
            'delivery_date' => 'nullable|date',
            'price_offered' => 'nullable|numeric',
        ]);

        $validated['client_id'] = $request->user()->id;

        $serviceRequest = ServiceRequest::create($validated);

        return response()->json(['data' => $serviceRequest->load('listing')]);
    }

 public function update(Request $httpRequest, ServiceRequest $request)
{
    $user = $httpRequest->user();

    $request->load('listing');

    if (!$request->listing) {
        return response()->json(['message' => 'Related listing not found'], 404);
    }

    if ($user->role !== 'provider' || $request->listing->provider_id !== $user->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $httpRequest->validate([
        'status'        => 'required|in:accepted,rejected,countered,completed',
        'counter_note'  => 'nullable|string',
        'price_offered' => 'nullable|numeric',
    ]);

    $request->fill($httpRequest->only('status','counter_note','price_offered'))->save();

    return response()->json($request->load('listing'));
}
}
