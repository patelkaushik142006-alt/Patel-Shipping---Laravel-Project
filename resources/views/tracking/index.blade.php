@extends('layouts.app')

@section('title', 'Tracking - Patel Shipping')

@section('content')

<h2>Shipment Tracking</h2>
<p class="text-muted">
    Search shipment and view tracking information.
</p>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Search Form --}}
<div class="card p-3 mb-4">

    <form method="GET" action="{{ route('tracking.index') }}">

        <div class="row">

            <div class="col-md-9">
                <label class="form-label">
                    Enter Shipment Number
                </label>

                <input
                    type="text"
                    name="shipment_no"
                    class="form-control"
                    placeholder="Enter Shipment Number"
                    value="{{ $shipmentNo }}"
                    required
                >
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    Search Shipment
                </button>
            </div>

        </div>

    </form>

</div>

@if($shipment)

    @php
        $latestUpdate = $shipment->trackingUpdates->last();
    @endphp

    {{-- Shipment Details --}}
    <div class="card p-3 mb-4">

        <h4>Shipment Details</h4>

        <div class="table-responsive">
            <table class="table table-bordered">

                <tr>
                    <th>Shipment Number</th>
                    <td>{{ $shipment->shipment_no }}</td>
                </tr>

                <tr>
                    <th>Sender Name</th>
                    <td>{{ $shipment->sender_name }}</td>
                </tr>

                <tr>
                    <th>Receiver Name</th>
                    <td>{{ $shipment->receiver_name }}</td>
                </tr>

                <tr>
                    <th>Origin</th>
                    <td>{{ $shipment->origin }}</td>
                </tr>

                <tr>
                    <th>Destination</th>
                    <td>{{ $shipment->destination }}</td>
                </tr>

                <tr>
                    <th>Transport Mode</th>
                    <td>{{ $shipment->transport_mode }}</td>
                </tr>

                <tr>
                    <th>Current Location</th>
                    <td>
                        {{ $latestUpdate?->location ?? 'Not Updated' }}
                    </td>
                </tr>

                <tr>
                    <th>Current Status</th>
                    <td>{{ $shipment->status }}</td>
                </tr>

                <tr>
                    <th>Shipment Date</th>
                    <td>
                        {{ $shipment->shipment_date
                            ? \Illuminate\Support\Carbon::parse($shipment->shipment_date)->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Expected Delivery</th>
                    <td>
                        {{ $shipment->expected_delivery
                            ? \Illuminate\Support\Carbon::parse($shipment->expected_delivery)->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>

            </table>
        </div>

    </div>

    {{-- Tracking History --}}
    <div class="card p-3 mb-4">

        <h4>Tracking History</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Date & Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Description</th>
                        <th>Updated By</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($shipment->trackingUpdates as $update)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $update->tracking_date?->format('d-m-Y h:i A') }}
                            </td>

                            <td>{{ $update->location }}</td>

                            <td>{{ $update->status }}</td>

                            <td>{{ $update->description ?? '-' }}</td>

                            <td>{{ $update->user?->name ?? 'Admin unavailable' }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                No Tracking History Available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    {{-- Add Tracking Update --}}
    <div class="card p-3 mb-4">

        <h4>Add Tracking Update</h4>

        <form method="POST"
              action="{{ route('tracking.updates.store', $shipment) }}">

            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Shipment Status *</label>

                    <select name="status" class="form-select" required>
                        @foreach([
                            'Pending',
                            'Booked',
                            'Picked Up',
                            'In Transit',
                            'Out for Delivery',
                            'Delivered',
                            'Cancelled'
                        ] as $status)

                            <option value="{{ $status }}"
                                @selected(old('status', $shipment->status) === $status)>
                                {{ $status }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Current Location *</label>

                    <input
                        type="text"
                        name="location"
                        class="form-control"
                        value="{{ old('location') }}"
                        placeholder="Enter current location"
                        required
                    >
                </div>

                <div class="col-md-12">
                    <label class="form-label">Description</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter tracking update details"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tracking Date & Time *</label>

                    <input
                        type="datetime-local"
                        name="tracking_date"
                        class="form-control"
                        value="{{ old('tracking_date', now()->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>

            </div>

            <div class="mt-3">

                <button type="submit" class="btn btn-primary">
                    Add Tracking Update
                </button>

            </div>

        </form>

    </div>

@elseif($shipmentNo !== '')

    <div class="alert alert-warning">
        Shipment Not Found. Please check the Shipment Number.
    </div>

@endif

@endsection
