@extends('layouts.app')

@section('content')

@php
    $companyName = DB::table('company_settings')
        ->where('id', 1)
        ->value('company_name') ?? 'Patel Shipping';
@endphp

<h2>Welcome to {{ $companyName }} 🚢</h2>
<p>Shipping Management Dashboard</p>

<!-- Dashboard Statistics -->

<div class="row mt-4">

    <div class="col-md-4 mb-3">
        <div class="stat-card blue">
            <h5>Total Shipments</h5>
            <h1>{{ $total }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card orange">
            <h5>Pending Shipments</h5>
            <h1>{{ $pending }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card blue">
            <h5>Booked Shipments</h5>
            <h1>{{ $booked }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card purple">
            <h5>Picked Up Shipments</h5>
            <h1>{{ $pickedUp }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card orange">
            <h5>In Transit Shipments</h5>
            <h1>{{ $inTransit }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card blue">
            <h5>Out for Delivery</h5>
            <h1>{{ $outForDelivery }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card green">
            <h5>Delivered Shipments</h5>
            <h1>{{ $delivered }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card green">
            <h5>Completed Shipments</h5>
            <h1>{{ $completed }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card orange">
            <h5>Cancelled Shipments</h5>
            <h1>{{ $cancelled }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card purple">
            <h5>Total Customers</h5>
            <h1>{{ $totalCustomers }}</h1>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="stat-card blue">
            <h5>Total Revenue</h5>
            <h1>₹ {{ number_format($totalRevenue, 2) }}</h1>
        </div>
    </div>

</div>

<!-- Quick Access -->

<div class="stat-card mt-3">

    <h4>Quick Access</h4>

    <a href="{{ route('shipments.create') }}"
       class="btn btn-primary">
        Add Shipment
    </a>

    <a href="{{ route('customers.index') }}"
       class="btn btn-primary">
        View Customers
    </a>

    <a href="{{ route('tracking.index') }}"
       class="btn btn-primary">
        Track Shipment
    </a>

    <a href="{{ route('reports.index') }}"
       class="btn btn-primary">
        View Reports
    </a>

</div>

<style>
.stat-card.purple {
    border-left: 5px solid #a78bfa !important;
}
</style>

@endsection
