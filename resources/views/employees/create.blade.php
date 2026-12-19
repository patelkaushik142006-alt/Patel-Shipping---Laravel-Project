
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="mb-4">
        <h2 class="fw-bold text-primary">Add Employee</h2>
        @php
    $companyName = DB::table('company_settings')
        ->where('id', 1)
        ->value('company_name') ?? 'Patel Shipping';
@endphp

<p>Create a new employee for {{ $companyName }}</p>
    </div>

    <!-- Employee Form Card -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">➕ Employee Details</h5>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('employees.store') }}" method="POST">

                @csrf

                <div class="row g-4">

                    <!-- Employee Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Employee Name *
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter Employee Name"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Email Address *
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter Email Address"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Mobile Number *
                        </label>

                        <input type="text"
                               name="mobile_no"
                               class="form-control"
                               placeholder="Enter 10 Digit Mobile Number"
                               value="{{ old('mobile_no') }}"
                               maxlength="10"
                               required>
                    </div>

                    <!-- Branch -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Branch Name *
                        </label>

                        <select name="branch_id"
                                class="form-select"
                                required>

                            <option value="">Select Branch</option>

                            @foreach($branches as $branch)

                                <option value="{{ $branch->id }}"
                                    {{ old('id') == $branch->id ? 'selected' : '' }}>

                                    {{ $branch->branch_name }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Password *
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter Password"
                               required>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Confirm Password *
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Confirm Password"
                               required>
                    </div>

                </div>

                <hr class="my-4">

                <!-- Buttons -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        ➕ Create Employee
                    </button>

                    <button type="reset" class="btn btn-secondary px-4">
                        Reset
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
