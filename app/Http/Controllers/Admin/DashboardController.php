<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $totalBookings = Booking::count();
        $todayBookings = Booking::whereDate('pickup_datetime', today())->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        
        $totalDrivers = Driver::where('status', 'active')->count();
        $availableDrivers = Driver::where('status', 'active')
            ->where('availability_status', 'available')
            ->count();
        
        $totalVehicles = Vehicle::where('status', 'active')->count();
        $availableVehicles = Vehicle::where('status', 'active')
            ->where('availability_status', 'available')
            ->count();
        
        $totalClients = Client::where('status', 'active')->count();
        
        $totalRevenue = Invoice::where('status', 'paid')->sum('total_amount');
        $pendingRevenue = Invoice::where('status', 'pending')->sum('total_amount');
        
        $recentBookings = Booking::with(['client', 'driver', 'vehicle'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        $upcomingBookings = Booking::with(['client', 'driver', 'vehicle'])
            ->where('status', 'confirmed')
            ->whereDate('pickup_datetime', '>=', today())
            ->orderBy('pickup_datetime', 'asc')
            ->take(10)
            ->get();
        
        $expiringDocuments = [];
        
        $driversWithExpiringLicense = Driver::whereDate('license_expiry', '<=', now()->addDays(30))
            ->where('license_expiry', '>=', today())
            ->get();
        
        foreach ($driversWithExpiringLicense as $driver) {
            $expiringDocuments[] = [
                'type' => 'Permis de conduire',
                'entity' => 'Chauffeur: ' . $driver->first_name . ' ' . $driver->last_name,
                'expiry_date' => $driver->license_expiry,
                'days_remaining' => now()->diffInDays($driver->license_expiry)
            ];
        }
        
        $vehiclesWithExpiringInsurance = Vehicle::whereDate('insurance_expiry', '<=', now()->addDays(30))
            ->where('insurance_expiry', '>=', today())
            ->get();
        
        foreach ($vehiclesWithExpiringInsurance as $vehicle) {
            $expiringDocuments[] = [
                'type' => 'Assurance véhicule',
                'entity' => 'Véhicule: ' . $vehicle->registration_number,
                'expiry_date' => $vehicle->insurance_expiry,
                'days_remaining' => now()->diffInDays($vehicle->insurance_expiry)
            ];
        }
        
        return view('admin.dashboard', compact(
            'totalBookings', 'todayBookings', 'pendingBookings', 'completedBookings',
            'totalDrivers', 'availableDrivers', 'totalVehicles', 'availableVehicles',
            'totalClients', 'totalRevenue', 'pendingRevenue',
            'recentBookings', 'upcomingBookings', 'expiringDocuments'
        ));
    }
}