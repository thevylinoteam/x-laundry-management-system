<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Accept a pickup booking from the mobile app. In the operational phase
     * this creates a full Order; for now it records the request.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => ['nullable', 'exists:services,id'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'pickup_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        ContactMessage::create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'subject' => 'Mobile pickup booking',
            'message' => "Service: ".($data['service_id'] ?? 'n/a')."\nPickup: {$data['pickup_address']} on {$data['pickup_date']}\nNotes: ".($data['notes'] ?? '-'),
        ]);

        return response()->json(['message' => 'Your pickup request has been received. Our team will confirm shortly.'], 201);
    }
}
