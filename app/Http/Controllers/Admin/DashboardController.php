<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Announcement;
use App\Models\DonationRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_donors' => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'pending_requests' => DonationRequest::where('status', 'pending')->count(),
            'accepted_requests' => DonationRequest::where('status', 'accepted')->count(),
            'total_announcements' => Announcement::count(),
            'active_announcements' => Announcement::where('is_active', true)->count(),
        ];

        $blood_groups = User::where('role', 'user')
            ->selectRaw('blood_group, count(*) as count')
            ->groupBy('blood_group')
            ->get()
            ->pluck('count', 'blood_group');

        $recent_requests = DonationRequest::with(['requester', 'donor'])
            ->latest()
            ->take(5)
            ->get();

        $recent_users = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'blood_groups', 'recent_requests', 'recent_users'));
    }
}
