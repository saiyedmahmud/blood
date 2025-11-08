<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class EligibleController extends Controller
{
    public function index(Request $request)
    {
        $cutoff = now()->subMonths(4)->toDateString();
        
        $query = User::whereNotNull('last_donation_date')
            ->whereDate('last_donation_date', '<=', $cutoff)
            ->where('role', 'user');

        // Filter by blood group
        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $users = $query->paginate(10)->withQueryString();

        return view('eligible.index', compact('users'));
    }
}
