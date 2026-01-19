<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">


    @if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
    @endif

    <div class="container mt-5">
        <div class="card shadow p-4" style="max-width: 600px; margin: auto;">
            <h2 class="text-centre mb-4">Login </h2>
            <form method="POST" action="{{route('login.process')}}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{old('email')}}" />

                    @error('email')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>


                <button type="submit" class="btn btn-primary w-100">login</button>

            </form>
        </div>
</body>

</html>