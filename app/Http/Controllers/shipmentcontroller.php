<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    private const STATUSES = [
        'Pending', 'Booked', 'Picked Up', 'In Transit',
        'Out for Delivery', 'Delivered', 'Cancelled',
    ];

  public function index(Request $request)
{
    $query = Shipment::with('customer');

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('shipment_no', 'like', "%{$search}%")
              ->orWhere('receiver_name', 'like', "%{$search}%")
              ->orWhere('receiver_mobile', 'like', "%{$search}%")
              ->orWhere('destination', 'like', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $shipments = $query->latest()->paginate(10);

    $statuses = [
        'Pending',
        'Booked',
        'Picked Up',
        'In Transit',
        'Out for Delivery',
        'Delivered',
        'Cancelled'
    ];

    return view('shipments.index', compact(
        'shipments',
        'statuses'
    ));
}
  public function create()
{
    $customers = Customer::orderBy('name')->get();

    $statuses = [
        'Pending',
        'Booked',
        'Picked Up',
        'In Transit',
        'Out for Delivery',
        'Delivered',
        'Cancelled'
    ];

    $shipment = new Shipment();

    $isEdit = false;

    return view('shipments.create', compact(
        'customers',
        'statuses',
        'shipment',
        'isEdit'
    ));
}
    public function store(Request $request)
    {
        $data = $this->validateShipment($request);
        $data['shipment_no'] = 'PS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        $shipment = Shipment::create($data);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment created successfully. Shipment No: ' . $shipment->shipment_no);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load('customer');
        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
{
    $customers = Customer::orderBy('name')->get();

    $statuses = [
        'Pending',
        'Booked',
        'Picked Up',
        'In Transit',
        'Out for Delivery',
        'Delivered',
        'Cancelled'
    ];

    $isEdit = true;

    return view('shipments.edit', compact(
        'shipment',
        'customers',
        'statuses',
        'isEdit'
    ));
}

    public function update(Request $request, Shipment $shipment)
    {
        $shipment->update($this->validateShipment($request));
        return redirect()->route('shipments.show', $shipment)->with('success', 'Shipment updated successfully.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('shipments.index')->with('success', 'Shipment deleted successfully.');
    }

    private function validateShipment(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'sender_name' => ['required', 'string', 'max:150'],
            'sender_mobile' => ['nullable', 'string', 'max:15'],
            'sender_address' => ['required', 'string', 'max:1000'],
            'receiver_name' => ['required', 'string', 'max:150'],
            'receiver_mobile' => ['required', 'string', 'max:15'],
            'receiver_address' => ['required', 'string', 'max:1000'],
            'origin' => ['required', 'string', 'max:150'],
            'destination' => ['required', 'string', 'max:150'],
            'goods_description' => ['nullable', 'string', 'max:1000'],
            'quantity' => ['required', 'integer', 'min:1'],
            'weight' => ['required', 'numeric', 'min:0'],
            'transport_mode' => ['required', 'in:Road,Sea,Air,Rail'],
            'shipping_charges' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['required', 'in:Unpaid,Partial,Paid'],
            'status' => ['required', 'in:' . implode(',', self::STATUSES)],
            'shipment_date' => ['required', 'date'],
            'expected_delivery' => ['nullable', 'date', 'after_or_equal:shipment_date'],
        ]);
    }
}

