<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Shipments
        $total = DB::table('shipments')->count();

        // Shipment Status Counts
        $pending = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['pending'])
            ->count();

        $booked = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['booked'])
            ->count();

        $pickedUp = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['picked up'])
            ->count();

        $inTransit = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['in transit'])
            ->count();

        $outForDelivery = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['out for delivery'])
            ->count();

        $delivered = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['delivered'])
            ->count();

        $completed = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['completed'])
            ->count();

        $cancelled = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['cancelled'])
            ->count();

        // Total Customers
        $totalCustomers = DB::table('customers')->count();

        // Total Revenue (Paid Shipments Only)
        $totalRevenue = DB::table('shipments')
            ->whereRaw('LOWER(TRIM(payment_status)) = ?', ['paid'])
            ->sum('shipping_charges');

        return view('dashboard', compact(
            'total',
            'pending',
            'booked',
            'pickedUp',
            'inTransit',
            'outForDelivery',
            'delivered',
            'completed',
            'cancelled',
            'totalCustomers',
            'totalRevenue'
        ));
    }
}
