<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ManagerOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * @property int $id
 */
class TeamController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id')->get();
        $pendingOtp = Cache::get('manager_otp_' . Auth::id());

        return view('admin.team.index', compact('users', 'pendingOtp'));
    }

    public function sendOtp(Request $request)
    {
        /** @var User $admin */
        $admin = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(['manager', 'admin'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $otp = (string) random_int(100000, 999999);
        $cacheKey = 'manager_otp_' . $admin->getAuthIdentifier();

        Cache::put($cacheKey, [
            'otp' => $otp,
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'],
        ], now()->addMinutes(10));

        Mail::to($admin->email)->send(
            new ManagerOtpMail($otp, $data['name'], $data['email'], $data['role'])
        );

        return back()->with('success', 'OTP sent to your registered email (' . $admin->email . ') for ' . strtoupper($data['role']) . ' account.');
    }

    public function verifyAndCreate(Request $request)
    {
        /** @var User $admin */
        $admin = $request->user();

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $cacheKey = 'manager_otp_' . $admin->getAuthIdentifier();
        $pending = Cache::get($cacheKey);

        if (!$pending || !hash_equals((string) $pending['otp'], (string) $request->otp)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        if (User::where('email', $pending['email'])->exists()) {
            Cache::forget($cacheKey);
            return back()->withErrors(['otp' => 'This email is already registered.']);
        }

        $role = in_array($pending['role'] ?? 'manager', ['admin', 'manager'], true)
            ? $pending['role']
            : 'manager';

        User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'password' => $pending['password'],
            'role' => $role,
            'is_active' => true,
            'is_admin' => $role === 'admin',
        ]);

        Cache::forget($cacheKey);

        return back()->with('success', 'New ' . ucfirst($role) . ' ID created successfully.');
    }

    public function updateRole(Request $request, User $user)
    {
        if ((int) $user->getAuthIdentifier() === (int) Auth::id()) {
            return back()->withErrors(['user' => 'You cannot change your own role here.']);
        }

        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'manager'])],
        ]);

        $user->update([
            'role' => $data['role'],
            'is_admin' => $data['role'] === 'admin',
        ]);

        return back()->with('success', 'Role updated to ' . strtoupper($data['role']) . ' for ' . $user->email . '.');
    }

    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => $request->password,
        ]);

        return back()->with('success', 'Password updated for ' . $user->email . '.');
    }

    public function toggleStatus(User $user)
    {
        if ((int) $user->getAuthIdentifier() === (int) Auth::id()) {
            return back()->withErrors(['user' => 'You cannot deactivate your own account.']);
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        return back()->with('success', 'Account status updated for ' . $user->email . '.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->getAuthIdentifier() === (int) Auth::id()) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        $user->delete();

        return back()->with('success', 'User account removed.');
    }
}