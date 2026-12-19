@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">

    <div class="col-md-6 mb-3">
        <label>Customer Name</label>
        <input type="text" name="name"
            class="form-control"
            value="{{ old('name', $customer->name ?? '') }}"
            required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Company Name</label>
        <input type="text" name="company_name"
            class="form-control"
            value="{{ old('company_name', $customer->company_name ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email"
            class="form-control"
            value="{{ old('email', $customer->email ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Mobile Number</label>
        <input type="text" name="phone"
            class="form-control"
            value="{{ old('phone', $customer->phone ?? '') }}"
            maxlength="10" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Alternate Number</label>
        <input type="text" name="alternate_number"
            class="form-control"
            value="{{ old('alternate_number', $customer->alternate_number ?? '') }}"
            maxlength="10">
    </div>

    <div class="col-md-6 mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>

    <div class="col-md-4 mb-3">
        <label>City</label>
        <input type="text" name="city" class="form-control"
            value="{{ old('city', $customer->city ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>State</label>
        <input type="text" name="state" class="form-control"
            value="{{ old('state', $customer->state ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label>Pincode</label>
        <input type="text" name="pincode" class="form-control"
            value="{{ old('pincode', $customer->pincode ?? '') }}"
            maxlength="6">
    </div>

    <div class="col-md-6 mb-3">
        <label>GST Number</label>
        <input type="text" name="gst_number" class="form-control"
            value="{{ old('gst_number', $customer->gst_number ?? '') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>Registration Date</label>
        <input type="date" name="registration_date"
            class="form-control"
            value="{{ old('registration_date', isset($customer) ? $customer->registration_date : date('Y-m-d')) }}"
            required>
    </div>

</div>

<button type="submit" class="btn btn-primary">
    Save Customer
</button>

<a href="{{ route('customers.index') }}" class="btn btn-secondary">
    Cancel
</a>