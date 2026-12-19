@extends('layouts.app')

@section('title', 'Customer History - Patel Shipping')

@section('content')

<h2>Customer History</h2>

<div class="card p-3 mb-3">
    <h5>{{ $customer->name }}</h5>
    <p>Customer ID: {{ $customer->customer_code }}</p>
    <p>phone: {{ $customer->phone }}</p>
</div>

<h4>Shipment History</h4>

<div class="table-responsive">
<table class="table table-bordered">

    <thead>
        <tr>
            <th>Shipment Number</th>
            <th>Origin</th>
            <th>Destination</th>
            <th>Shipment Date</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($shipments as $shipment)
        <tr>
            <td>{{ $shipment->shipment_no }}</td>
            <td>{{ $shipment->origin }}</td>
            <td>{{ $shipment->destination }}</td>
            <td>{{ $shipment->shipment_date }}</td>
            <td>{{ $shipment->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">
                No Shipment History Found
            </td>
        </tr>
        @endforelse
    </tbody>

</table>
</div>

{{ $shipments->links() }}

<a href="{{ route('customers.index') }}" class="btn btn-secondary">
    Back to Customers
</a>

@endsection