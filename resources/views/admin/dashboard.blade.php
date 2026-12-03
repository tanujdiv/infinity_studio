@extends('layouts.admin')

@section('title', 'Admin Dashboard | Infinity Studios Lush')
@section('page_title', 'Studio Analytics & Overview')
@section('page_subtitle', 'Real-time performance metrics, booking inquiries, and portfolio insights')

@push('styles')
    <style>
        .dashboard-kpi-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 14px;
        }

        .dashboard-charts-top {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .dashboard-charts-bottom {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .dashboard-chart-box-lg {
            position: relative;
            height: 250px;
            width: 100%;
        }

        .dashboard-chart-box-md {
            position: relative;
            height: 230px;
            width: 100%;
        }

        @media (min-width: 480px) {
            .dashboard-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) {
            .dashboard-kpi-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .dashboard-chart-box-lg {
                height: 290px;
            }

            .dashboard-chart-box-md {
                height: 260px;
            }
        }

        @media (min-width: 1024px) {
            .dashboard-charts-top {
                grid-template-columns: repeat(12, minmax(0, 1fr));
                gap: 20px;
            }

            .dashboard-trend-col {
                grid-column: span 7 / span 7;
            }

            .dashboard-category-col {
                grid-column: span 5 / span 5;
            }

            .dashboard-charts-bottom {
                grid-template-columns: repeat(12, minmax(0, 1fr));
                gap: 20px;
            }

            .dashboard-status-col {
                grid-column: span 5 / span 5;
            }

            .dashboard-recent-col {
                grid-column: span 7 / span 7;
            }
        }

        @media (min-width: 1280px) {
            .dashboard-kpi-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">

        <!-- KPI Summary Cards -->
        <div class="dashboard-kpi-grid">

            <div class="admin-card admin-card-gold">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Total Bookings</span>
                    <span class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-calendar-check"></i>
                    </span>
                </div>
                <p class="font-serif-luxury text-3xl text-white font-bold mt-2">{{ $stats['bookings_total'] }}</p>
                <p class="text-[11px] text-brand-goldLight mt-1">{{ $stats['bookings_new'] }} new inquiries</p>
            </div>

            <div class="admin-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Hero Sliders</span>
                    <span class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-sliders"></i>
                    </span>
                </div>
                <p class="font-serif-luxury text-3xl text-white font-bold mt-2">{{ $stats['sliders_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Active banner slides</p>
            </div>

            <div class="admin-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Services</span>
                    <span class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-camera-retro"></i>
                    </span>
                </div>
                <p class="font-serif-luxury text-3xl text-white font-bold mt-2">{{ $stats['services_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Luxury offerings</p>
            </div>

            <div class="admin-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Gallery Photos</span>
                    <span class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-images"></i>
                    </span>
                </div>
                <p class="font-serif-luxury text-3xl text-white font-bold mt-2">{{ $stats['gallery_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">Curated portraits</p>
            </div>

            <div class="admin-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Cinema Films</span>
                    <span class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-film"></i>
                    </span>
                </div>
                <p class="font-serif-luxury text-3xl text-white font-bold mt-2">{{ $stats['films_count'] }}</p>
                <p class="text-[11px] text-neutral-400 mt-1">4K wedding stories</p>
            </div>

            <div class="admin-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">Client Reviews</span>
                    <span class="w-8 h-8 rounded-lg bg-brand-gold/15 text-brand-gold flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-star"></i>
                    </span>
                </div>
                <p class="font-serif-luxury text-3xl text-white font-bold mt-2">{{ $stats['reviews_count'] }}</p>
                <p class="text-[11px] text-emerald-400 mt-1">5.0 ★ Average</p>
            </div>

        </div>

        <!-- Top Graphs Row -->
        <div class="dashboard-charts-top">

            <div class="admin-card admin-card-gold dashboard-trend-col">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.22em] text-brand-gold font-semibold block">Booking Velocity</span>
                        <h2 class="font-serif-luxury text-2xl text-white font-bold">Monthly Inquiries (Last 6 Months)</h2>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full bg-brand-gold/15 text-brand-goldLight border border-brand-gold/30">
                        Confirmed: {{ $stats['bookings_confirmed'] }}
                    </span>
                </div>
                <div class="dashboard-chart-box-lg">
                    <canvas id="bookingsTrendChart"></canvas>
                </div>
            </div>

            <div class="admin-card admin-card-gold dashboard-category-col">
                <div class="mb-4">
                    <span class="text-[10px] uppercase tracking-[0.22em] text-brand-gold font-semibold block">Portfolio Mix</span>
                    <h2 class="font-serif-luxury text-2xl text-white font-bold">Gallery by Category</h2>
                </div>
                <div class="dashboard-chart-box-lg">
                    <canvas id="galleryCategoryChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Bottom Graph + Recent Bookings -->
        <div class="dashboard-charts-bottom">

            <div class="admin-card dashboard-status-col">
                <div class="mb-4">
                    <span class="text-[10px] uppercase tracking-[0.22em] text-brand-gold font-semibold block">Lead Pipeline</span>
                    <h2 class="font-serif-luxury text-2xl text-white font-bold">Bookings by Status</h2>
                </div>
                <div class="dashboard-chart-box-md">
                    <canvas id="bookingStatusChart"></canvas>
                </div>
            </div>

            <div class="admin-card dashboard-recent-col">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.22em] text-brand-gold font-semibold block">Latest Leads</span>
                        <h2 class="font-serif-luxury text-2xl text-white font-bold">Recent Booking Inquiries</h2>
                    </div>
                    @if (Route::has('admin.bookings.index'))
                        <a href="{{ route('admin.bookings.index') }}" class="text-xs text-brand-gold hover:text-brand-goldLight uppercase tracking-wider font-semibold">
                            View All →
                        </a>
                    @endif
                </div>

                @if ($recentBookings->isEmpty())
                    <div class="py-12 px-4 text-center border border-dashed border-white/10 rounded-xl">
                        <p class="text-sm text-neutral-300">No booking inquiries received yet.</p>
                        <p class="text-xs text-neutral-500 mt-1">Submissions from the website's "Direct Connect" form will appear here.</p>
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
                                        <td class="py-3 pr-4 font-semibold text-white whitespace-nowrap">{{ $booking->client_name }}</td>
                                        <td class="py-3 pr-4 text-neutral-300 whitespace-nowrap">{{ $booking->phone }}</td>
                                        <td class="py-3 pr-4 text-neutral-400">{{ $booking->event_type ?? 'General' }}</td>
                                        <td class="py-3 pr-4 text-neutral-400 whitespace-nowrap">{{ $booking->event_date?->format('d M Y') ?? 'Flexible' }}</td>
                                        <td class="py-3 whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] uppercase font-bold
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

        new Chart(document.getElementById('bookingsTrendChart'), {
            type: 'line',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Booking Inquiries',
                    data: @json($monthlyBookingCounts),
                    borderColor: '#D4A359',
                    backgroundColor: 'rgba(212, 163, 89, 0.18)',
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
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 14, usePointStyle: true }
                    }
                }
            }
        });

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