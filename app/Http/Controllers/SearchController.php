<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $bg = $request->query('blood_group', '');
        $city = $request->query('city', '');

        $users = User::query()
            ->where('role', 'user')
            ->withCount('donations')
            ->when($bg, fn($q,$v) => $q->where('blood_group', $v))
            ->when($city, fn($q,$v) => $q->where('city', 'LIKE', "%{$v}%"))
            ->paginate(10)
            ->withQueryString();

        $cities = ['Dhaka', 'Chittagong', 'Sylhet', 'Rajshahi', 'Khulna', 'Barisal', 'Rangpur', 'Mymensingh'];

        return view('search.index', compact('users', 'bg', 'city', 'cities'));
    }
}
