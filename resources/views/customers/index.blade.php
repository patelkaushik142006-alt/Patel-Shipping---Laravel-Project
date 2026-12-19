@extends('layouts.app')

@section('title', 'Customers - Patel Shipping')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Customers</h2>

    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        + Add Customer
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('customers.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search"
            class="form-control"
            placeholder="Search Customer ID, Name, Mobile, Email"
            value="{{ request('search') }}">

        <button class="btn btn-dark" type="submit">Search</button>

        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            Clear
        </a>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>Customer ID</th>
            <th>Customer Name</th>
            <th>Company Name</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>City</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($customers as $customer)
        <tr>
            <td>{{ $customer->customer_code }}</td>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->company_name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->city }}</td>

            <td>
                <a href="{{ route('customers.show', $customer) }}"
                   class="btn btn-info btn-sm">View</a>

                <a href="{{ route('customers.edit', $customer) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="{{ route('customers.history', $customer) }}"
                   class="btn btn-success btn-sm">History</a>

                <form action="{{ route('customers.destroy', $customer) }}"
                      method="POST" style="display:inline;"
                      onsubmit="return confirm('Are you sure you want to delete this customer?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No Customers Found</td>
        </tr>
        @endforelse
    </tbody>

</table>
</div>

{{ $customers->links() }}

@endsection