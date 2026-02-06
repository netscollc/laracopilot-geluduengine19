<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $bookings = Booking::with(['client', 'driver', 'vehicle'])
            ->orderBy('pickup_datetime', 'desc')
            ->paginate(15);
        
        return view('admin.bookings.index', compact('bookings'));
    }
    
    public function create()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $clients = Client::where('status', 'active')->get();
        $drivers = Driver::where('status', 'active')->get();
        $vehicles = Vehicle::where('status', 'active')->get();
        
        return view('admin.bookings.create', compact('clients', 'drivers', 'vehicles'));
    }
    
    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'pickup_address' => 'required|string|max:500',
            'dropoff_address' => 'required|string|max:500',
            'pickup_datetime' => 'required|date',
            'wheelchair_accessible' => 'required|boolean',
            'passenger_count' => 'required|integer|min:1',
            'special_requirements' => 'nullable|string',
            'estimated_price' => 'required|numeric|min:0',
            'driver_id' => 'nullable|exists:drivers,id',
            'vehicle_id' => 'nullable|exists:vehicles,id'
        ]);
        
        $validated['booking_number'] = 'BK' . strtoupper(substr(uniqid(), -8));
        $validated['status'] = 'confirmed';
        $validated['commission_rate'] = 15.00;
        
        Booking::create($validated);
        
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Réservation créée avec succès!');
    }
    
    public function show($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $booking = Booking::with(['client', 'driver', 'vehicle'])->findOrFail($id);
        
        return view('admin.bookings.show', compact('booking'));
    }
    
    public function edit($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $booking = Booking::findOrFail($id);
        $clients = Client::where('status', 'active')->get();
        $drivers = Driver::where('status', 'active')->get();
        $vehicles = Vehicle::where('status', 'active')->get();
        
        return view('admin.bookings.edit', compact('booking', 'clients', 'drivers', 'vehicles'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'pickup_address' => 'required|string|max:500',
            'dropoff_address' => 'required|string|max:500',
            'pickup_datetime' => 'required|date',
            'wheelchair_accessible' => 'required|boolean',
            'passenger_count' => 'required|integer|min:1',
            'special_requirements' => 'nullable|string',
            'estimated_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'driver_id' => 'nullable|exists:drivers,id',
            'vehicle_id' => 'nullable|exists:vehicles,id'
        ]);
        
        $booking = Booking::findOrFail($id);
        $booking->update($validated);
        
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Réservation mise à jour avec succès!');
    }
    
    public function destroy($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        Booking::findOrFail($id)->delete();
        
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Réservation supprimée avec succès!');
    }
    
    public function assignDriver(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'vehicle_id' => 'required|exists:vehicles,id'
        ]);
        
        $booking = Booking::findOrFail($id);
        $booking->update([
            'driver_id' => $validated['driver_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'status' => 'confirmed'
        ]);
        
        return redirect()->route('admin.bookings.show', $id)
            ->with('success', 'Chauffeur assigné avec succès!');
    }
}