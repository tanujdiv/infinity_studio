@extends('layouts.admin')

@section('title', 'Admin Dashboard | Infinity Studios Lush')
@section('page_title', 'Studio Analytics & Overview')
@section('page_subtitle', 'Real-time performance metrics, booking inquiries, and portfolio insights')

@section('content')
    <div class="space-y-8">

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4">

            <div class="bg-brand-cardDeep border border-brand-gold/30 rounded-2xl p-4 sm:p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Total Bookings</span>
                    <span
                        class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs">
                        <i class="fa-solid fa-calendar-check"></i>
                    </span>
                </div>
                <p class="font-serif text-3xl text-white font-bold mt-2">{{ $stats['bookings_total'] }}</p>
                <p class="text-[11px] text-brand-goldLight mt-1">{{ $stats['bookings_new'] }} new inquiries</p>
            </div>

            <div class="bg-brand-cardDeep border border-white/10 rounded-2xl p-4 sm:p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Hero Sliders</span>
                    <span
                        class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs">
                        <i class="fa-solid fa-sliders"></i>
                    </span>
                </div>
                <p class="font-serif text-3xl text-white font-bold mt-2">{{ $stats['sliders_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Active banner slides</p>
            </div>

            <div class="bg-brand-cardDeep border border-white/10 rounded-2xl p-4 sm:p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Services</span>
                    <span
                        class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs">
                        <i class="fa-solid fa-camera-retro"></i>
                    </span>
                </div>
                <p class="font-serif text-3xl text-white font-bold mt-2">{{ $stats['services_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Luxury offerings</p>
            </div>

            <div class="bg-brand-cardDeep border border-white/10 rounded-2xl p-4 sm:p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Gallery Photos</span>
                    <span
                        class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs">
                        <i class="fa-solid fa-images"></i>
                    </span>
                </div>
                <p class="font-serif text-3xl text-white font-bold mt-2">{{ $stats['gallery_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Curated portraits</p>
            </div>

            <div class="bg-brand-cardDeep border border-white/10 rounded-2xl p-4 sm:p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Cinema Films</span>
                    <span
                        class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs">
                        <i class="fa-solid fa-film"></i>
                    </span>
                </div>
                <p class="font-serif text-3xl text-white font-bold mt-2">{{ $stats['films_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">4K wedding stories</p>
            </div>

            <div class="bg-brand-cardDeep border border-white/10 rounded-2xl p-4 sm:p-5 shadow-lg">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Client Reviews</span>
                    <span
                        class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs">
                        <i class="fa-solid fa-star"></i>
                    </span>
                </div>
                <p class="font-serif text-3xl text-white font-bold mt-2">{{ $stats['reviews_count'] }}</p>
                <p class="text-[11px] text-emerald-400 mt-1">5.0 ★ Average</p>
            </div>

        </div>

        <!-- Analytics Graphs Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Monthly Booking Trend Line Chart -->
            <div class="lg:col-span-7 bg-brand-cardDeep border border-brand-gold/25 rounded-2xl p-5 sm:p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.25em] text-brand-gold font-semibold">Booking
                            Velocity</span>
                        <h2 class="font-serif text-xl text-white font-bold">Monthly Inquiries (Last 6 Months)</h2>
                    </div>
                    <span
                        class="text-xs px-3 py-1 rounded-full bg-brand-gold/15 text-brand-goldLight border border-brand-gold/30">
                        Confirmed: {{ $stats['bookings_confirmed'] }}
                    </span>
                </div>
                <div class="relative h-72">
                    <canvas id="bookingsTrendChart"></canvas>
                </div>
            </div>

            <!-- Gallery Category Distribution Doughnut Chart -->
            <div class="lg:col-span-5 bg-brand-cardDeep border border-brand-gold/25 rounded-2xl p-5 sm:p-6 shadow-xl">
                <div class="mb-4">
                    <span class="text-[10px] uppercase tracking-[0.25em] text-brand-gold font-semibold">Portfolio Mix</span>
                    <h2 class="font-serif text-xl text-white font-bold">Gallery by Category</h2>
                </div>
                <div class="relative h-72 flex items-center justify-center">
                    <canvas id="galleryCategoryChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Booking Status Bar Chart + Recent Bookings & Reviews -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Booking Pipeline Status Bar Chart -->
            <div class="lg:col-span-4 bg-brand-cardDeep border border-white/10 rounded-2xl p-5 sm:p-6 shadow-xl">
                <div class="mb-4">
                    <span class="text-[10px] uppercase tracking-[0.25em] text-brand-gold font-semibold">Lead Pipeline</span>
                    <h2 class="font-serif text-xl text-white font-bold">Bookings by Status</h2>
                </div>
                <div class="relative h-64">
                    <canvas id="bookingStatusChart"></canvas>
                </div>
            </div>

            <!-- Recent Booking Inquiries Table -->
            <div class="lg:col-span-8 bg-brand-cardDeep border border-white/10 rounded-2xl p-5 sm:p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.25em] text-brand-gold font-semibold">Latest
                            Leads</span>
                        <h2 class="font-serif text-xl text-white font-bold">Recent Booking Inquiries</h2>
                    </div>
                    @if (Route::has('admin.bookings.index'))
                        <a href="{{ route('admin.bookings.index') }}"
                            class="text-xs text-brand-gold hover:text-brand-goldLight uppercase tracking-wider font-semibold">
                            View All →
                        </a>
                    @endif
                </div>

                @if ($recentBookings->isEmpty())
                    <div class="py-12 text-center border border-dashed border-white/10 rounded-xl">
                        <p class="text-sm text-neutral-400">No booking inquiries received yet.</p>
                        <p class="text-xs text-neutral-500 mt-1">Submissions from the website's "Direct Connect" form will
                            appear here.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-neutral-400 uppercase tracking-wider text-[10px]">
                                    <th class="py-3 pr-4">Client</th>
                                    <th class="py-3 pr-4">Phone</th>
                                    <th class="py-3 pr-4">Event</th>
                                    <th class="py-3 pr-4">Date</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach ($recentBookings as $booking)
                                                <tr>
                                                    <td class="py-3 pr-4 font-semibold text-white">{{ $booking->client_name }}</td>
                                                    <td class="py-3 pr-4 text-neutral-300">{{ $booking->phone }}</td>
                                                    <td class="py-3 pr-4 text-neutral-400">{{ $booking->event_type ?? 'General' }}</td>
                                                    <td class="py-3 pr-4 text-neutral-400">
                                                        {{ $booking->event_date?->format('d M Y') ?? 'Flexible' }}</td>
                                                    <td class="py-3">
                                                        <span
                                                            class="px-2.5 py-1 rounded-full text-[10px] uppercase font-bold
                                                                        {{ $booking->status === 'confirmed' ? 'bg-emerald-500/20 text-emerald-300' :
                                    ($booking->status === 'contacted' ? 'bg-blue-500/20 text-blue-300' :
                                        ($booking->status === 'cancelled' ? 'bg-red-500/20 text-red-300' : 'bg-brand-gold/20 text-brand-goldLight')) }}">
                                                            {{ $booking->status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color = '#a3a3a3';
        Chart.defaults.font.family = '"Montserrat", sans-serif';

        // 1. Monthly Bookings Line Chart
        new Chart(document.getElementById('bookingsTrendChart'), {
            type: 'line',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Booking Inquiries',
                    data: @json($monthlyBookingCounts),
                    borderColor: '#D4A359',
                    backgroundColor: 'rgba(212, 163, 89, 0.16)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#ECC880',
                    pointBorderColor: '#080808',
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(255, 255, 255, 0.06)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Gallery Category Doughnut Chart
        new Chart(document.getElementById('galleryCategoryChart'), {
            type: 'doughnut',
            data: {
                labels: @json($categoryLabels),
                datasets: [{
                    data: @json($categoryCounts),
                    backgroundColor: ['#D4A359', '#ECC880', '#9A6D2C', '#F6E3B4', '#6E4E1E'],
                    borderColor: '#161616',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, usePointStyle: true }
                    }
                }
            }
        });

        // 3. Booking Status Bar Chart
        new Chart(document.getElementById('bookingStatusChart'), {
            type: 'bar',
            data: {
                labels: @json(array_keys($statusCounts)),
                datasets: [{
                    label: 'Leads',
                    data: @json(array_values($statusCounts)),
                    backgroundColor: ['#D4A359', '#38bdf8', '#34d399', '#f87171'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(255, 255, 255, 0.06)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
@endpush