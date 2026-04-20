<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $isDoctor = $user->hasRole('doctor');
        $doctor   = $isDoctor ? $user->doctor : null;

        if ($isDoctor && $doctor) {
            // Scoped to this doctor only
            $totalPatients       = $doctor->patients()->count();
            $totalDoctors        = null;
            $todayAppointments   = Appointment::where('doctor_id', $doctor->id)->whereDate('appointment_date', today())->count();
            $pendingAppointments = Appointment::where('doctor_id', $doctor->id)->where('status', 'pending')->count();
            $monthRevenue        = null;

            $recentAppointments = Appointment::with(['patient', 'doctor.user'])
                ->where('doctor_id', $doctor->id)
                ->orderByDesc('appointment_date')
                ->take(5)
                ->get();

            $revenueChart = [];
            $topDoctors   = collect();

            $appointmentStats = Appointment::where('doctor_id', $doctor->id)
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        } else {
            // Full access for admin / receptionist / accountant
            $totalPatients       = Patient::count();
            $totalDoctors        = Doctor::where('is_active', true)->count();
            $todayAppointments   = Appointment::whereDate('appointment_date', today())->count();
            $pendingAppointments = Appointment::where('status', 'pending')->count();
            $monthRevenue        = Invoice::where('status', 'paid')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('total');

            $recentAppointments = Appointment::with(['patient', 'doctor.user'])
                ->orderByDesc('appointment_date')
                ->take(5)
                ->get();

            $monthlyRevenue = Invoice::where('status', 'paid')
                ->whereYear('payment_date', now()->year)
                ->selectRaw('MONTH(payment_date) as month, SUM(total) as total')
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $revenueChart = [];
            for ($m = 1; $m <= 12; $m++) {
                $revenueChart[] = $monthlyRevenue[$m] ?? 0;
            }

            $topDoctors = Doctor::withCount('appointments')
                ->with('user')
                ->orderByDesc('appointments_count')
                ->take(5)
                ->get();

            $appointmentStats = Appointment::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        }

        return view('dashboard', compact(
            'totalPatients', 'totalDoctors', 'todayAppointments',
            'pendingAppointments', 'monthRevenue', 'recentAppointments',
            'revenueChart', 'topDoctors', 'appointmentStats', 'isDoctor', 'doctor'
        ));
    }
}
