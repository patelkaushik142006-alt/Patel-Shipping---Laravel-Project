<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Patel Shipping</title>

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

        a {
            color: #064b79;
            text-decoration: none;
        }

        .message {
            color: red;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>🚢 Patel Shipping</h2>

    <center>
        <h3>Forgot Password?</h3>
        <p>Enter your registered email address.</p>
    </center>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="message">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p class="message">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('password.email') }}" method="POST">

        @csrf

        <input type="email"
               name="email"
               placeholder="Enter Registered Email"
               required>

        <button type="submit">Send Reset Link</button>

    </form>

    <center>
        <p><a href="{{ route('login') }}">Back to Login</a></p>
    </center>

</div>

</body>
</html>
