<?php

namespace App\Http\Controllers;

use App\Models\DonationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DonationRequestNotification;
use App\Mail\DonationRequestAccepted;

class DonationRequestController extends Controller
{
    // Show all donation requests for the authenticated user
    public function index()
    {
        $user = auth()->user();
        
        // Requests I made
        $myRequests = DonationRequest::where('requester_id', $user->id)
            ->with('donor')
            ->latest()
            ->get();
        
        // Requests made to me (as a donor)
        $requestsToMe = DonationRequest::where('donor_id', $user->id)
            ->with('requester')
            ->latest()
            ->get();
        
        return view('donation-requests.index', compact('myRequests', 'requestsToMe'));
    }

    // Show form to create a donation request to a specific donor
    public function create(User $user)
    {
        return view('donation-requests.create', compact('user'));
    }

    // Store a new donation request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_id' => 'required|exists:users,id',
            'blood_group' => 'required|string',
            'patient_name' => 'required|string|max:255',
            'patient_condition' => 'required|string',
            'hospital_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'needed_date' => 'required|date',
            'needed_time' => 'required',
            'additional_notes' => 'nullable|string',
        ]);

        $validated['requester_id'] = auth()->id();
        $validated['status'] = 'pending';

        $donationRequest = DonationRequest::create($validated);
        
        // Load relationships for the email
        $donationRequest->load(['donor', 'requester']);

        // Send email notification to donor if they have an email
        if ($donationRequest->donor && $donationRequest->donor->email) {
            try {
                Mail::to($donationRequest->donor->email)->send(new DonationRequestNotification($donationRequest));
            } catch (\Exception $e) {
                // Log the error but don't stop the process
                \Log::error('Failed to send donation request email: ' . $e->getMessage());
            }
        }

        return redirect()->route('donation-requests.index')->with('success', 'Donation request sent successfully!');
    }

    // Accept a donation request
    public function accept(DonationRequest $donationRequest)
    {
        // Only the donor can accept
        if ($donationRequest->donor_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $donationRequest->update(['status' => 'accepted']);

        // Load relationships for the email
        $donationRequest->load(['donor', 'requester']);

        // Send email notification to requester if they have an email
        if ($donationRequest->requester && $donationRequest->requester->email) {
            try {
                Mail::to($donationRequest->requester->email)->send(new DonationRequestAccepted($donationRequest));
            } catch (\Exception $e) {
                // Log the error but don't stop the process
                \Log::error('Failed to send acceptance email: ' . $e->getMessage());
            }
        }

        return redirect()->route('donation-requests.index')->with('success', 'You have accepted the donation request!');
    }

    // Reject a donation request
    public function reject(DonationRequest $donationRequest)
    {
        // Only the donor can reject
        if ($donationRequest->donor_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $donationRequest->update(['status' => 'rejected']);

        return redirect()->route('donation-requests.index')->with('success', 'You have rejected the donation request.');
    }
}
