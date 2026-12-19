<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Models\TrackingUpdate;

class TrackingController extends Controller
{
    // Tracking Search Page
    public function index(Request $request)
    {
        $shipmentNo = trim($request->input('shipment_no', ''));

        $shipment = null;

        if ($shipmentNo !== '') {
            $shipment = Shipment::with([
                'trackingUpdates.user'
            ])
            ->where('shipment_no', $shipmentNo)
            ->first();
        }

        return view('tracking.index', compact(
            'shipment',
            'shipmentNo'
        ));
    }

    // Add New Tracking Update
    public function store(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Booked,Picked Up,In Transit,Out for Delivery,Delivered,Cancelled',

            'location' => 'required|string|max:150',

            'description' => 'nullable|string|max:1000',

            'tracking_date' => 'required|date',
        ]);

        TrackingUpdate::create([
            'shipment_id' => $shipment->id,
            'status' => $validated['status'],
            'location' => $validated['location'],
            'description' => $validated['description'] ?? null,
            'updated_by' => auth()->id(),
            'tracking_date' => $validated['tracking_date'],
        ]);

        // Update current shipment status
        $shipment->status = $validated['status'];
        $shipment->save();

        return redirect()
            ->route('tracking.index', [
                'shipment_no' => $shipment->shipment_no
            ])
            ->with('success', 'Tracking Update Added Successfully!');
    }
}
