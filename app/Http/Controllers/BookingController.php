<?php

namespace App\Http\Controllers;

use App\Mail\NewBookingMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'event_type' => ['nullable', 'string', 'max:100'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'referral_code' => ['nullable', 'string', 'max:50'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking = Booking::create($validated);

        $notifyEmail = config('mail.notify_to') ?? env('ADMIN_NOTIFICATION_EMAIL') ?? config('mail.from.address');
        if ($notifyEmail) {
            try {
                Mail::to($notifyEmail)->send(new NewBookingMail($booking));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('booking_success', 'Thank you! Your booking inquiry has been received. Our team will connect with you shortly.');
    }
}