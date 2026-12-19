@extends('layouts.app')
@section('title', 'Shipment Details - Patel Shipping')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h2>Shipment Details</h2><p class="text-muted mb-0">{{ $shipment->shipment_no }}</p></div><div><a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-warning">Edit</a> <a href="{{ route('shipments.index') }}" class="btn btn-secondary">Back</a></div></div>
<div class="panel"><div class="row g-3">
    <div class="col-md-6"><h5>Shipment Information</h5><p><b>Shipment No:</b> {{ $shipment->shipment_no }}</p><p><b>Date:</b> {{ $shipment->shipment_date?->format('d-m-Y') }}</p><p><b>Status:</b> {{ $shipment->status }}</p><p><b>Expected Delivery:</b> {{ $shipment->expected_delivery?->format('d-m-Y') ?? 'Not set' }}</p><p><b>Transport:</b> {{ $shipment->transport_mode }}</p></div>
    <div class="col-md-6"><h5>Customer & Payment</h5><p><b>Customer:</b> {{ $shipment->customer?->name ?? 'Customer unavailable' }}</p><p><b>Payment:</b> {{ $shipment->payment_status }}</p><p><b>Shipping Charges:</b> ₹{{ number_format((float)$shipment->shipping_charges, 2) }}</p></div>
    <div class="col-md-6"><h5>Sender</h5><p>{{ $shipment->sender_name }}<br>{{ $shipment->sender_mobile }}<br>{{ $shipment->sender_address }}</p></div>
    <div class="col-md-6"><h5>Receiver</h5><p>{{ $shipment->receiver_name }}<br>{{ $shipment->receiver_mobile }}<br>{{ $shipment->receiver_address }}</p></div>
    <div class="col-md-6"><h5>Route</h5><p><b>Origin:</b> {{ $shipment->origin }}<br><b>Destination:</b> {{ $shipment->destination }}</p></div>
    <div class="col-md-6"><h5>Goods</h5><p><b>Description:</b> {{ $shipment->goods_description ?: '—' }}<br><b>Quantity:</b> {{ $shipment->quantity }}<br><b>Weight:</b> {{ $shipment->weight }} KG</p></div>
</div></div>
@endsection

