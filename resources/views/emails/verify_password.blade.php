<h2>Verify OTP</h2>

<form method="POST" action="{{ route('password.verify.otp') }}">
    @csrf

    <input type="hidden" name="email" value="{{ $email }}">

    <label>Enter OTP:</label><br>
    <input type="text" name="otp" required><br><br>

    <button type="submit">Verify OTP</button>
</form>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif
