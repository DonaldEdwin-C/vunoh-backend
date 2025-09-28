<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Listing;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_users'       => User::count(),
            'service_providers' => User::where('role', 'service_provider')->count(),
            'clients'           => User::where('role', 'client')->count(),
            'total_listings'    => Listing::count(),
            'pending_listings'  => Listing::where('status', 'pending')->count(),
            'approved_listings' => Listing::where('status', 'approved')->count(),
        ]);
    }
}
