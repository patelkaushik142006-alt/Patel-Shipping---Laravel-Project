@extends('layouts.app')
@section('title', 'Edit Shipment - Patel Shipping')
@section('content')
<h2>Edit Shipment: {{ $shipment->shipment_no }}</h2>
<div class="panel mt-3"><form method="POST" action="{{ route('shipments.update', $shipment) }}">@csrf @method('PUT') @include('shipments.form')</form></div>
@endsection
