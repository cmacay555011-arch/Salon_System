<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Payment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('service', 'payment')->latest()->get();
        
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::all();
        return view('appointments.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required|string|max:255'  // Manual text input
        ]);

        $service = Service::findOrFail($request->service_id);

        $appointment = Appointment::create([
            'customer_name' => $request->customer_name,
            'contact' => $request->contact,
            'service_id' => $request->service_id,
            'date' => $request->date,
            'time' => $request->time,  // Stores as text
            'price' => $service->price
        ]);

        Payment::create([
            'appointment_id' => $appointment->id,
            'amount' => $service->price,
            'status' => 'Unpaid'
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment created successfully!');
    }

    public function edit(Appointment $appointment)
    {
        $services = Service::all();
        return view('appointments.edit', compact('appointment', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required|string|max:255'  // Manual text input
        ]);

        $service = Service::findOrFail($request->service_id);
        
        $appointment->update([
            'customer_name' => $request->customer_name,
            'contact' => $request->contact,
            'service_id' => $request->service_id,
            'date' => $request->date,
            'time' => $request->time,  // Updates as text
            'price' => $service->price
        ]);

        if ($appointment->payment) {
            $appointment->payment->update(['amount' => $service->price]);
        }

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        if ($appointment->payment) {
            $appointment->payment->delete();
        }
        
        $appointment->delete();
        
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully!');
    }
}