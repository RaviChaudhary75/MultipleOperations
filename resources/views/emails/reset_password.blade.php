<h2>Reset Password</h2>

<form method="POST" action="{{ route('password.reset') }}">
    @csrf

    <input type="hidden" name="email" value="{{ $email }}">

    <label>New Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="password_confirmation" required><br><br>

    <button type="submit">Reset Password</button>
</form>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
