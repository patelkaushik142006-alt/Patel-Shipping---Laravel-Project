@extends('layouts.app')
@section('title', 'Shipments - Patel Shipping')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h2>Shipments</h2><p class="text-muted mb-0">Create, view and manage all shipments.</p></div>
    <a href="{{ route('shipments.create') }}" class="btn btn-primary">+ Add New Shipment</a>
</div>
<div class="panel">
    <form method="GET" action="{{ route('shipments.index') }}" class="row g-2 mb-3">
        <div class="col-md-6"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search shipment no, receiver, mobile or destination"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">All Statuses</option>@foreach($statuses as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>@endforeach</select></div>
        <div class="col-md-3"><button class="btn btn-primary">Search / Filter</button> <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
    <div class="table-responsive"><table class="table table-bordered table-hover align-middle">
        <thead class="table-light"><tr><th>Shipment No.</th><th>Customer</th><th>Receiver</th><th>Destination</th><th>Date</th><th>Status</th><th>Charges</th><th>Action</th></tr></thead>
        <tbody>
@forelse($shipments as $shipment)
<tr>
    {{-- Shipment Number --}}
    <td>{{ $shipment->shipment_no }}</td>

    {{-- Customer --}}
    <td>
        {{ $shipment->customer?->name ?? 'Customer unavailable' }}
    </td>

    {{-- Receiver --}}
    <td>
        {{ $shipment->receiver_name }}<br>
        <small>{{ $shipment->receiver_mobile }}</small>
    </td>

    {{-- Destination --}}
    <td>{{ $shipment->destination }}</td>

    {{-- Date --}}
    <td>{{ $shipment->shipment_date?->format('d-m-Y') }}</td>

    {{-- Status --}}
    <td>
        <span class="badge text-bg-warning">
            {{ $shipment->status }}
        </span>
    </td>

    {{-- Charges --}}
    <td>
        ₹{{ number_format((float)$shipment->shipping_charges, 2) }}
    </td>

    {{-- Action --}}
    <td class="text-nowrap">
        <a href="{{ route('shipments.show', $shipment) }}"
           class="btn btn-info btn-sm">View</a>

        <a href="{{ route('shipments.edit', $shipment) }}"
           class="btn btn-warning btn-sm">Edit</a>

        <form method="POST"
              action="{{ route('shipments.destroy', $shipment) }}"
              class="d-inline"
              onsubmit="return confirm('Delete this shipment?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="text-center">No shipments found.</td>
</tr>
@endforelse
        </tbody>
    </table></div>
    {{ $shipments->links() }}
</div>
@endsection

