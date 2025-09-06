<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
</head>
<body>
    <h2>Enter OTP sent to your email</h2>
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div>{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ url('/verify-otp') }}">
        @csrf
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit">Verify</button>
    </form>
</body>
</html>