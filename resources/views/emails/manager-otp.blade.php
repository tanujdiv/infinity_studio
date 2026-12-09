@php
    $roleLabel = ($targetRole ?? 'manager') === 'admin' ? 'Admin' : 'Manager';
@endphp

<h2>{{ $roleLabel }} Account Creation OTP</h2>
<p>Your OTP to create a new <strong>{{ $roleLabel }}</strong> account is: <strong>{{ $otp }}</strong></p>
<p><strong>Name:</strong> {{ $targetName }}</p>
<p><strong>Email:</strong> {{ $targetEmail }}</p>
<p><strong>Role:</strong> {{ $roleLabel }}</p>
<p>This OTP is valid for 10 minutes.</p>