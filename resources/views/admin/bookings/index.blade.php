@extends('layouts.admin')

@section('title', 'Booking Inquiries | Admin')
@section('page_title', 'Booking Inquiries')
@section('page_subtitle', 'Track event date requests, referral codes, and follow-up status')

@section('content')
    <div class="admin-card">
        @if ($bookings->isEmpty())
            <p class="text-center py-10 text-sm text-neutral-400">No booking inquiries found yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-white/10 text-neutral-400 uppercase tracking-wider text-[10px]">
                            <th class="py-3 pr-4">Client</th>
                            <th class="py-3 pr-4">Phone</th>
                            <th class="py-3 pr-4">Event & Date</th>
                            <th class="py-3 pr-4">Location / Ref</th>
                            <th class="py-3 pr-4">Notes</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="py-3.5 pr-4 font-semibold text-white">{{ $booking->client_name }}</td>
                                <td class="py-3.5 pr-4 text-neutral-300 whitespace-nowrap">{{ $booking->phone }}</td>
                                <td class="py-3.5 pr-4 text-neutral-300">
                                    <span class="block">{{ $booking->event_type ?? 'General' }}</span>
                                    <span class="text-[11px] text-neutral-500">{{ $booking->event_date?->format('d M Y') ?? 'Flexible Date' }}</span>
                                </td>
                                <td class="py-3.5 pr-4 text-neutral-400">
                                    <span class="block">{{ $booking->location ?? '-' }}</span>
                                    @if ($booking->referral_code)
                                        <span class="text-[10px] text-brand-gold">Ref: {{ $booking->referral_code }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 pr-4 text-neutral-400 max-w-xs">{{ $booking->message ?? '-' }}</td>
                                <td class="py-3.5 pr-4">
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                            class="px-2.5 py-1 rounded-lg bg-brand-cardDark border border-white/15 text-[11px] text-white">
                                            <option value="new" {{ $booking->status === 'new' ? 'selected' : '' }}>New</option>
                                            <option value="contacted" {{ $booking->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                            <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3.5 text-right">
                                    <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Delete this inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-500/15 hover:bg-red-500/25 text-red-300 text-[11px]">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection