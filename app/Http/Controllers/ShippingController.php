<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Models\Customer;
use App\Models\CompanySetting;

class ShippingController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $total = Shipment::count();

        $pending = Shipment::where(
            'status', 'Pending'
        )->count();

        $completed = Shipment::where(
            'status', 'Delivered'
        )->count();

        return view('dashboard', compact(
            'total', 'pending', 'completed'
        ));
    }

    // Shipments
    public function shipments()
    {
        $shipments = Shipment::latest()->get();

        return view('shipments.index', compact('shipments'));
    }

    // Customers
    public function customers()
    {
        $customers = Customer::latest()->get();

        return view('customers.index', compact('customers'));
    }

    // Tracking
    public function tracking(Request $request)
    {
        $shipment = null;

        if ($request->filled('tracking_number')) {
            $shipment = Shipment::where(
                'tracking_number',
                $request->tracking_number
            )->first();
        }

        return view('tracking', compact('shipment'));
    }

    // Reports
    public function reports()
    {
        $total = Shipment::count();

        $pending = Shipment::where(
            'status', 'Pending'
        )->count();

        $delivered = Shipment::where(
            'status', 'Delivered'
        )->count();

        return view('reports', compact(
            'total', 'pending', 'delivered'
        ));
    }

    // Settings
    public function settings()
    {
        $company = CompanySetting::first();

        return view('settings', compact('company'));
    }

    // Update Settings
    public function updateSettings(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'address' => 'nullable'
        ]);

        CompanySetting::updateOrCreate(
            ['id' => 1],
            $request->only([
                'company_name',
                'email',
                'phone',
                'address'
            ])
        );

        return redirect()->back()->with(
            'success',
            'Company settings updated successfully!'
        );
    }
}