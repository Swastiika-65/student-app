<!DOCTYPE html>
<html>
<head>
    <title>Middleware Test</title>
</head>
<body>

    <h2>Check VerifyAge Middleware</h2>

    {{-- Show error message --}}
    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form action="{{ url('/test-age') }}" method="POST">
        @csrf

        <label>Enter Age:</label>
        <input type="number" name="age" required>

        <br><br>

        <button type="submit">Submit</button>
    </form>

</body>
</html>
