<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['category','provider']);
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(20);
    }

    public function show(Listing $listing)
    {
        return $listing->load(['category','provider']);
    }

    public function update(Request $request, Listing $listing)
{
    $validated = $request->validate([
        'status' => 'required|in:pending,approved,rejected',
        'rejection_reason' => 'nullable|string',
    ]);

    $listing->status = $validated['status'];

    if ($validated['status'] === 'rejected') {
        $listing->rejection_reason = $validated['rejection_reason'] ?? 'Rejected by admin';
    } else {
        $listing->rejection_reason = null;
    }

    $listing->save();

    return response()->json(['message' => 'Listing updated', 'listing' => $listing]);
}


    public function approve(Listing $listing)
    {
        $listing->update(['status' => 'approved']);
        return response()->json(['message' => 'Listing approved', 'listing' => $listing]);
    }

    public function reject(Request $request, Listing $listing)
    {
        $listing->update([
            'status' => 'rejected',
            'rejection_reason' => $request->input('reason')
        ]);
        return response()->json(['message' => 'Listing rejected', 'listing' => $listing]);
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();
        return response()->json(['message' => 'Listing deleted']);
    }
}









