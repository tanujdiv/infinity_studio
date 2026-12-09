<h2>New Booking Inquiry Received</h2>
<p><strong>Client Name:</strong> {{ $booking->client_name }}</p>
<p><strong>Phone / WhatsApp:</strong> {{ $booking->phone }}</p>
<p><strong>Event Type:</strong> {{ $booking->event_type ?? 'General' }}</p>
<p><strong>Event Date:</strong> {{ optional($booking->event_date)->format('d M Y') ?? 'Flexible Date' }}</p>
<p><strong>City / Venue:</strong> {{ $booking->location ?? '-' }}</p>
<p><strong>Referral Code:</strong> {{ $booking->referral_code ?? '-' }}</p>
<p><strong>Notes:</strong> {{ $booking->message ?? '-' }}</p>