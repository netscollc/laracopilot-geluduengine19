<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $vehicles = Vehicle::with('driver')->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.vehicles.index', compact('vehicles'));
    }
    
    public function create()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $drivers = Driver::where('status', 'active')->get();
        
        return view('admin.vehicles.create', compact('drivers'));
    }
    
    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'wheelchair_accessible' => 'required|boolean',
            'passenger_capacity' => 'required|integer|min:1',
            'insurance_expiry' => 'required|date',
            'technical_inspection_expiry' => 'required|date',
            'driver_id' => 'nullable|exists:drivers,id',
            'status' => 'required|in:active,inactive,maintenance'
        ]);
        
        $validated['vehicle_number'] = 'VH' . strtoupper(substr(uniqid(), -6));
        $validated['availability_status'] = 'available';
        
        Vehicle::create($validated);
        
        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Véhicule créé avec succès!');
    }
    
    public function edit($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $vehicle = Vehicle::findOrFail($id);
        $drivers = Driver::where('status', 'active')->get();
        
        return view('admin.vehicles.edit', compact('vehicle', 'drivers'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $vehicle = Vehicle::findOrFail($id);
        
        $validated = $request->validate([
            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number,' . $id,
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'wheelchair_accessible' => 'required|boolean',
            'passenger_capacity' => 'required|integer|min:1',
            'insurance_expiry' => 'required|date',
            'technical_inspection_expiry' => 'required|date',
            'driver_id' => 'nullable|exists:drivers,id',
            'status' => 'required|in:active,inactive,maintenance',
            'availability_status' => 'required|in:available,busy,maintenance'
        ]);
        
        $vehicle->update($validated);
        
        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Véhicule mis à jour avec succès!');
    }
    
    public function destroy($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        Vehicle::findOrFail($id)->delete();
        
        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Véhicule supprimé avec succès!');
    }
}