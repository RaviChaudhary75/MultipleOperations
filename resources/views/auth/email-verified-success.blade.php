<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body style="font-family:Arial; text-align:center; margin-top:100px;">

    @if($status === 'success')
        <h1 style="color:green;">✅ {{ $message }}</h1>
        <p>You may now login to your account.</p>
        <a href="{{ route('login.form') }}">Go to Login</a>
    @else
        <h1 style="color:red;">❌ {{ $message }}</h1>
    @endif

</body>
</html>
