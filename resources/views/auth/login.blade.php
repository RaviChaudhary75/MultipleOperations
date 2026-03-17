<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login</title>
</head>
<body class ="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class ="col-md-6">
                <div class="card shadow">
                    <div class ="card-header bg-primary text-white">
                        <h4 class="mb-0">Login</h4>
                         <a href="{{ route('password.request') }}" class="btn btn-danger btn-sm">Reset Password</a>
                    </div>
                    <div class="card-body">
                        @if(session()->has('error'))
                            <div class ="alert alert-danger">
                                {{session()->get('error')}}
                            </div>
                            @endif

                
                            <form method="POST" action="{{ route('login.store') }}" >
                                @csrf
                                <div class="mb-3">
                                    <label for ="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                    @error('email')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                    @error('password')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Login</button>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
