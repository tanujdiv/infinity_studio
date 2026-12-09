@extends('layouts.admin')

@section('title', 'Team & Admin/Manager Access | Admin')
@section('page_title', 'Team & Role Controls')
@section('page_subtitle', 'Create Admin or Manager IDs via Admin Email OTP, switch roles, reset passwords, and manage status')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Step 1 Send OTP + Step 2 Verify OTP & Create Account -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Step 1: Send OTP to Admin Email -->
            <div class="admin-card admin-card-gold space-y-4">
                <h2 class="font-serif-luxury text-xl text-white font-bold border-b border-white/10 pb-2">
                    1. Send OTP to Create Admin / Manager ID
                </h2>
                <p class="text-xs text-neutral-400 leading-relaxed">
                    OTP will be sent to your registered Admin email (<span
                        class="text-brand-goldLight font-semibold">{{ auth()->user()->email }}</span>).
                </p>

                <form method="POST" action="{{ route('admin.team.send-otp') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Account Role
                            *</label>
                        @php $selectedRole = old('role', $pendingOtp['role'] ?? 'manager'); @endphp
                        <select name="role" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                            <option value="manager" {{ $selectedRole === 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="admin" {{ $selectedRole === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $pendingOtp['name'] ?? '') }}" required
                            placeholder="Full Name"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>

                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Email Address
                            *</label>
                        <input type="email" name="email" value="{{ old('email', $pendingOtp['email'] ?? '') }}" required
                            placeholder="user@example.com"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>

                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">Password (Min 8
                            chars) *</label>
                        <input type="password" name="password" required placeholder="********"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                    </div>

                    <button type="submit" style="padding: 11px 22px; gap: 8px;"
                        class="admin-gold-btn inline-flex items-center justify-center font-bold text-xs uppercase tracking-wider rounded-full shadow-lg hover:scale-[1.01] transition">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Send Verification OTP</span>
                    </button>
                </form>
            </div>

            <!-- Step 2: Verify OTP & Create Account -->
            <div class="admin-card space-y-4">
                <h2 class="font-serif-luxury text-xl text-white font-bold border-b border-white/10 pb-2">
                    2. Verify OTP & Create ID
                </h2>

                @if ($pendingOtp)
                    <p class="text-xs text-emerald-300">
                        Pending <strong>{{ strtoupper($pendingOtp['role'] ?? 'manager') }}</strong> request for:
                        <strong>{{ $pendingOtp['name'] }}</strong> ({{ $pendingOtp['email'] }})
                    </p>
                @else
                    <p class="text-xs text-neutral-400">
                        First send OTP using Step 1, then enter the 6-digit code here.
                    </p>
                @endif

                <form method="POST" action="{{ route('admin.team.verify-otp') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider text-neutral-400 mb-1">6-Digit OTP
                            *</label>
                        <input type="text" name="otp" maxlength="6" pattern="\d{6}" required placeholder="123456"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white tracking-widest">
                    </div>

                    <button type="submit" style="padding: 11px 22px; gap: 8px;"
                        class="admin-gold-btn inline-flex items-center justify-center font-bold text-xs uppercase tracking-wider rounded-full shadow-lg hover:scale-[1.01] transition">
                        <i class="fa-solid fa-shield-check text-xs"></i>
                        <span>Verify & Create Account</span>
                    </button>
                </form>
            </div>

        </div>

        <!-- Right Column: Manage Roles, Passwords & Status -->
        <div class="lg:col-span-7 admin-card space-y-4">
            <h2 class="font-serif-luxury text-xl text-white font-bold border-b border-white/10 pb-2">
                Accounts, Role Switch, Password Reset & Status Control
            </h2>

            <div class="space-y-4">
                @foreach ($users as $member)
                    @php
                        $isCurrentUser = (int) $member->id === (int) auth()->id();
                        $memberRoleLabel = $member->isAdmin() ? 'Admin' : 'Manager';
                    @endphp
                    <div class="p-4 rounded-xl bg-black/40 border border-white/10 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-white">
                                    {{ $member->name }}
                                    <span
                                        class="ml-2 text-[10px] px-2 py-0.5 rounded-full bg-brand-gold/20 text-brand-goldLight uppercase tracking-wider">
                                        {{ $memberRoleLabel }}
                                    </span>
                                    <span
                                        class="ml-1 text-[10px] px-2 py-0.5 rounded-full {{ $member->is_active ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' }}">
                                        {{ $member->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </p>
                                <p class="text-xs text-neutral-400">{{ $member->email }}</p>
                            </div>

                            @if (!$isCurrentUser)
                                <div class="flex flex-wrap items-center gap-2">
                                    <!-- Role Switch Form (Manager <-> Admin) -->
                                    <form method="POST" action="{{ route('admin.team.role', $member) }}"
                                        class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role"
                                            class="px-2.5 py-1.5 rounded-lg bg-brand-cardDark border border-white/15 text-[11px] text-white">
                                            <option value="manager" {{ !$member->isAdmin() ? 'selected' : '' }}>Manager</option>
                                            <option value="admin" {{ $member->isAdmin() ? 'selected' : '' }}>Admin</option>
                                        </select>
                                        <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg border border-brand-gold/40 text-brand-goldLight hover:bg-brand-gold hover:text-black text-[11px] font-semibold transition">
                                            Set Role
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.team.status', $member) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg border border-brand-gold/40 text-brand-goldLight hover:bg-brand-gold hover:text-black text-[11px] font-semibold transition">
                                            {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.team.destroy', $member) }}"
                                        onsubmit="return confirm('Remove this account permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-red-300 text-[11px] font-semibold transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <!-- Admin Password Reset Form for Any Account -->
                        <form method="POST" action="{{ route('admin.team.password', $member) }}"
                            class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-white/10">
                            @csrf
                            @method('PATCH')
                            <input type="password" name="password" required minlength="8" placeholder="New Password"
                                class="px-3 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                            <input type="password" name="password_confirmation" required minlength="8"
                                placeholder="Confirm Password"
                                class="px-3 py-2 rounded-xl bg-brand-cardDark border border-white/15 focus:border-brand-gold focus:outline-none text-xs text-white">
                            <button type="submit"
                                class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-white text-[11px] font-semibold uppercase tracking-wider transition">
                                Update Password
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection