@extends('layouts.app')

@section('content')

<div class="settings-page {{ $settings->theme_enabled && $settings->theme == 'dark' ? 'dark-theme' : '' }}">

    <h2>⚙ Company Settings</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

   

    
{{-- COMPANY SETTINGS --}}

<div class="settings-card">

    <h3>🏢 Company Information</h3>

    @if(auth()->user()->role == 'admin')

        {{-- ADMIN CAN EDIT COMPANY SETTINGS --}}

        <form id="settingsForm"
              action="{{ route('settings.update') }}"
              method="POST">

            @csrf

            <label>Company Name</label>
            <input type="text" name="company_name"
                value="{{ old('company_name', $settings->company_name) }}"
                required>

            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email', $settings->email) }}"
                required>

            <label>Phone</label>
            <input type="text" name="phone"
                value="{{ old('phone', $settings->phone) }}"
                maxlength="10">

            <label>Address</label>
            <textarea name="address" rows="3">{{ old('address', $settings->address) }}</textarea>

            <hr>

            <h3>🎨 Theme Settings</h3>

            <label>Choose Theme</label>

            <select name="theme">
                <option value="light"
                    {{ $settings->theme == 'light' ? 'selected' : '' }}>
                    Light
                </option>

                <option value="dark"
                    {{ $settings->theme == 'dark' ? 'selected' : '' }}>
                    Dark
                </option>
            </select>

            <label class="toggle-label">
                <input type="checkbox"
                    name="theme_enabled"
                    value="1"
                    {{ $settings->theme_enabled ? 'checked' : '' }}>
                Theme ON / OFF
            </label>

            <div class="button-group">

                <button type="submit" class="update-btn">
                    Update Settings
                </button>

                <button type="button" class="reset-btn"
                    onclick="resetSettingsForm()">
                    Reset
                </button>

            </div>

        </form>

    @else

        {{-- EMPLOYEE CAN ONLY VIEW COMPANY SETTINGS --}}

        <label>Company Name</label>
        <input type="text"
            value="{{ $settings->company_name }}" readonly>

        <label>Email</label>
        <input type="email"
            value="{{ $settings->email }}" readonly>

        <label>Phone</label>
        <input type="text"
            value="{{ $settings->phone }}" readonly>

        <label>Address</label>
        <textarea rows="3" readonly>{{ $settings->address }}</textarea>

        <p style="color:#777; margin-top:15px;">
            Company information can only be changed by Admin.
        </p>

    @endif

</div>
    {{-- CHANGE PASSWORD FORM --}}

    <div class="settings-card">

        <h3>🔒 Change Password</h3>

        <form id="passwordForm" action="{{ route('settings.password') }}" method="POST">
            

           @csrf

    <label>Current Password</label>
    <input type="password" name="current_password">

    <label>New Password</label>
    <input type="password" name="new_password">

    <label>Confirm New Password</label>
    <input type="password" name="new_password_confirmation">

    <button type="submit" class="update-btn">
    Change Password
</button>

<button type="reset" class="reset-btn">
    Reset
</button>
</form>
    </div>

</div>


<style>
    /* Dark Theme */

.settings-page.dark-theme {
    background: #172033;
    color: white;
    min-height: 100vh;
    padding: 25px;
}

.settings-page.dark-theme .settings-card {
    background: #26354c;
    color: white;
}

.settings-page.dark-theme input,
.settings-page.dark-theme textarea,
.settings-page.dark-theme select {
    background: #172033;
    color: white;
    border: 1px solid #53647b;
}

.settings-page.dark-theme small {
    color: #ddd;
}

.settings-page {
    padding: 25px;
    color: #222;
}

.settings-card {
    background: white;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.settings-card label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
    font-weight: 600;
}

.settings-card input:not([type="checkbox"]),
.settings-card textarea,
.settings-card select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

.settings-card input[type="checkbox"] {
    width: auto;
}

.settings-card small {
    color: #777;
}

.toggle-label {
    display: flex !important;
    align-items: center;
    gap: 10px;
}

.update-btn {
    background: #0878d1;
    color: white;
    padding: 12px 22px;
    border: none;
    border-radius: 5px;
    margin-top: 20px;
    cursor: pointer;
}

.update-btn:hover {
    background: #075da5;
}

.alert {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
}
.button-group {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.button-group button {
    padding: 12px 22px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

/* Reset Button - Blue Color */

.reset-btn {
    background: #0878d1;
    color: white;
    padding: 12px 22px;
    border: none;
    border-radius: 5px;
    margin-top: 20px;
    cursor: pointer;
}


.update-btn:hover {
    background: #075da5;
}
</style>
<script>
function resetSettingsForm() {

    const form = document.getElementById('settingsForm');

    if (!form) {
        alert('Settings form not found!');
        return;
    }

    // Company Name, Email, Phone ખાલી
    form.querySelectorAll(
        'input[type="text"], input[type="email"]'
    ).forEach(function(input) {
        input.value = '';
    });

    // Address ખાલી
    form.querySelector('textarea[name="address"]').value = '';

    // Logo file reset
   

    // Theme Light
    form.querySelector('select[name="theme"]').value = 'light';

    // Theme OFF
    form.querySelector(
        'input[name="theme_enabled"]'
    ).checked = false;
}
</script>
@endsection