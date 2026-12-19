@extends('layouts.app')

@section('title', 'Add Customer - Patel Shipping')

@section('content')

<h2>Add New Customer</h2>

<div class="card p-4 mt-3">

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        @include('customers.form')

    </form>

</div>

@endsection