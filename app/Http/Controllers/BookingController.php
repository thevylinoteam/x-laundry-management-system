<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        return view('pages.booking', [
            'services' => Service::active()->ordered()->get(),
        ]);
    }

    /**
     * Phase 1 booking capture. In the operational phase this creates a full
     * Order with pickup/delivery scheduling, pricing and rider assignment.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'service_id' => ['nullable', 'exists:services,id'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'pickup_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Stored as a contact message for now; upgraded to Orders in Phase 2.
        \App\Models\ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => 'Pickup booking request',
            'message' => "Service: ".($data['service_id'] ?? 'n/a')."\nPickup: {$data['pickup_address']} on {$data['pickup_date']}\nNotes: ".($data['notes'] ?? '-'),
        ]);

        return back()->with('status', 'Your pickup request has been received! Our team will confirm shortly.');
    }
}
