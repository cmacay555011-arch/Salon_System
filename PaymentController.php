<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Appointment;

class PaymentController extends Controller
{
    /**
     * Display all payments
     */
    public function index()
    {
        $payments = Payment::with('appointment')->latest()->paginate(10);
        $totalPaid = Payment::where('status', 'Paid')->sum('amount');
        $totalUnpaid = Payment::where('status', 'Unpaid')->sum('amount');

        return view('payments.index', compact('payments', 'totalPaid', 'totalUnpaid'));
    }

    /**
     * Show create payment form
     */
    public function create()
    {
        $appointments = Appointment::with('service')
            ->whereDoesntHave('payment')
            ->orWhereHas('payment', function($q) {
                $q->where('status', 'Unpaid');
            })
            ->get();

        return view('payments.create', compact('appointments'));
    }

    /**
     * Store payment in database
     */
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string|in:Paid,Unpaid,Pending'
        ]);

        // Check if payment already exists
        $existingPayment = Payment::where('appointment_id', $request->appointment_id)->first();
        
        if ($existingPayment) {
            $existingPayment->update([
                'amount' => $request->amount,
                'status' => $request->status,
            ]);
            $message = 'Payment updated successfully';
        } else {
            Payment::create($request->only(['appointment_id', 'amount', 'status']));
            $message = 'Payment created successfully';
        }

        return redirect()->route('payments.index')
            ->with('success', $message);
    }

    /**
     * Show single payment
     */
    public function show(Payment $payment)
    {
        $payment->load('appointment.service');
        return view('payments.show', compact('payment'));
    }

    /**
     * Show edit form
     */
    public function edit(Payment $payment)
    {
        $appointments = Appointment::with('service')->get();
        return view('payments.edit', compact('payment', 'appointments'));
    }

    /**
     * Update payment
     */
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string|in:Paid,Unpaid,Pending'
        ]);

        $payment->update($request->only(['appointment_id', 'amount', 'status']));

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully');
    }

    /**
     * Delete payment
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully');
    }

    /**
     * Mark payment as paid
     */
    public function markAsPaid(Payment $payment)
    {
        $payment->update(['status' => 'Paid']);
        return redirect()->back()->with('success', 'Payment marked as paid');
    }
}