<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Payment;

class AuthController extends Controller
{
    // ── Show Login Page ──────────────────────────────────────────
    public function showLogin()
    {
        // Already logged in → redirect to dashboard
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    // ── Process Login Form ───────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $adminEmail    = config('app.admin_email', 'admin@edupay.com');
        $adminPassword = config('app.admin_password', 'admin123');

        if ($request->email === $adminEmail && $request->password === $adminPassword) {
            $request->session()->regenerate();
            $request->session()->put('admin_logged_in', true);
            $request->session()->put('admin_email', $request->email);
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Invalid email or password. Please try again.');
    }

    // ── Logout ───────────────────────────────────────────────────
    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    // ── Dashboard ────────────────────────────────────────────────
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalCourses'   => Course::count(),
            'totalStaff'     => Staff::count(),
            'totalStudents'  => Student::count(),
            'totalRevenue'   => Payment::where('status', 'paid')->sum('amount'),
            'recentPayments' => Payment::with(['student', 'course'])->latest()->take(6)->get(),
        ]);
    }
}
