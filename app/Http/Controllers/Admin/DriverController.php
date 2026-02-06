<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $drivers = Driver::orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.drivers.index', compact('drivers'));
    }
    
    public function create()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        return view('admin.drivers.create');
    }
    
    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email',
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
            'license_expiry' => 'required|date',
            'driver_type' => 'required|in:independent,company',
            'company_name' => 'nullable|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:active,inactive,suspended'
        ]);
        
        $validated['driver_number'] = 'DR' . strtoupper(substr(uniqid(), -6));
        $validated['availability_status'] = 'available';
        
        Driver::create($validated);
        
        return redirect()->route('admin.drivers.index')
            ->with('success', 'Chauffeur créé avec succès!');
    }
    
    public function show($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $driver = Driver::with(['bookings', 'vehicles'])->findOrFail($id);
        
        return view('admin.drivers.show', compact('driver'));
    }
    
    public function edit($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $driver = Driver::findOrFail($id);
        
        return view('admin.drivers.edit', compact('driver'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $driver = Driver::findOrFail($id);
        
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email,' . $id,
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
            'license_expiry' => 'required|date',
            'driver_type' => 'required|in:independent,company',
            'company_name' => 'nullable|string|max:255',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:active,inactive,suspended',
            'availability_status' => 'required|in:available,busy,offline'
        ]);
        
        $driver->update($validated);
        
        return redirect()->route('admin.drivers.index')
            ->with('success', 'Chauffeur mis à jour avec succès!');
    }
    
    public function destroy($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        Driver::findOrFail($id)->delete();
        
        return redirect()->route('admin.drivers.index')
            ->with('success', 'Chauffeur supprimé avec succès!');
    }
}