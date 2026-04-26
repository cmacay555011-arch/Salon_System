<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total appointments
        $totalAppointments = Appointment::count();

        // Total revenue from paid payments
        $totalRevenue = Payment::where('status', 'Paid')->sum('amount');

        // Get latest 5 appointments
        $recentAppointments = Appointment::latest()->take(5)->get();

        return view('dashboard', [
            'totalAppointments' => $totalAppointments,
            'totalRevenue' => $totalRevenue,
            'recentAppointments' => $recentAppointments
        ]);
    }
}