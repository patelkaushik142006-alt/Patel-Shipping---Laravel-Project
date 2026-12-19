@extends('layouts.app')

@section('title', 'Edit Customer - Patel Shipping')

@section('content')

<h2>Edit Customer</h2>

<div class="card p-4 mt-3">

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')

        @include('customers.form')

    </form>

</div>

@endsection