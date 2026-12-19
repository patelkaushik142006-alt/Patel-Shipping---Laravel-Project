<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - Patel Shipping</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #eaf2f8;
        }

        .login-box {
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px #bbb;
        }

        h2 {
            text-align: center;
            color: #064b79;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #064b79;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>🚢 Patel Shipping</h2>

    <center><h3>Reset Password</h3></center>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('password.update') }}" method="POST">

        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input type="email"
               name="email"
               value="{{ $email }}"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="New Password"
               required>

        <input type="password"
               name="password_confirmation"
               placeholder="Confirm New Password"
               required>

        <button type="submit">Update Password</button>

    </form>

</div>

</body>
</html>
