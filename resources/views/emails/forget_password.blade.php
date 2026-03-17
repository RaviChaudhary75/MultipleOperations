<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h2>Forgot Password</h2>

<form method="POST" action="{{ route('password.send.otp') }}">
    @csrf

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Send OTP</button>
</form>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($errors->any())
    <p style="color:red">{{ $errors->first() }}</p>
@endif

</body>
</html>
