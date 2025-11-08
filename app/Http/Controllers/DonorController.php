<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function show(User $user)
    {
        // load donations count and recent donations
        $user->loadCount('donations');
        $donations = $user->donations()->orderByDesc('donated_at')->limit(10)->get();

        return view('donors.show', compact('user', 'donations'));
    }
}
