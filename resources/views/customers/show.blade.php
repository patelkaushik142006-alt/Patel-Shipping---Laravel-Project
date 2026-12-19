@extends('layouts.app')

@section('title', 'Customer Details - Patel Shipping')

@section('content')

<h2>Customer Details</h2>

<div class=" p-4 mt-3">

    <p><strong>Customer ID:</strong> {{ $customer->customer_code }}</p>
    <p><strong>Customer Name:</strong> {{ $customer->name }}</p>
    <p><strong>Company Name:</strong> {{ $customer->company_name }}</p>
    <p><strong>Email:</strong> {{ $customer->email }}</p>
    <p><strong>Mobile:</strong> {{ $customer->phone }}</p>
    <p><strong>Alternate Number:</strong> {{ $customer->alternate_number }}</p>
    <p><strong>Address:</strong> {{ $customer->address }}</p>
    <p><strong>City:</strong> {{ $customer->city }}</p>
    <p><strong>State:</strong> {{ $customer->state }}</p>
    <p><strong>Pincode:</strong> {{ $customer->pincode }}</p>
    <p><strong>GST Number:</strong> {{ $customer->gst_number }}</p>
    <p><strong>Registration Date:</strong> {{ $customer->registration_date }}</p>

    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
        Back
    </a>

</div>

@endsection