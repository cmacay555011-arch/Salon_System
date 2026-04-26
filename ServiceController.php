<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display all services
     */
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    /**
     * Show create service form
     */
    public function create()
    {
        return view('services.create');
    }

    /**
     * Store new service
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        Service::create($request->only(['name', 'price']));

        return redirect()->route('services.index')
            ->with('success', 'Service created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    /**
     * Update service
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $service->update($request->only(['name', 'price']));

        return redirect()->route('services.index')
            ->with('success', 'Service updated successfully!');
    }

    /**
     * Delete service
     */
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')
            ->with('success', 'Service deleted successfully!');
    }
}