@extends('layouts.app')
@section('title', 'Add Shipment - Patel Shipping')
@section('content')
<h2>Add New Shipment</h2><p class="text-muted">Enter sender, receiver and parcel information.</p>
<div class="panel mt-3"><form method="POST" action="{{ route('shipments.store') }}">@csrf @include('shipments.form')</form></div>
@endsection

