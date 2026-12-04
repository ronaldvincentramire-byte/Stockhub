<!DOCTYPE html>
<html>
<head>
    <title>Register - StockHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f4f9; }
        .login-card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,.1); overflow: hidden; }
        .login-header { background: #212529; color: white; padding: 24px; text-align: center; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card">
                <div class="login-header">
                    <h3 class="fw-bold mb-0">📦 StockHub</h3>
                    <small>Create your account</small>
                </div>
                <div class="card-body p-4">
                    <h5 class="text-center mb-3">Register</h5>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $e)
                                <div>{{ $e }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Juan Dela Cruz" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
                        </div>
                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                        </div>
                        <button class="btn btn-dark w-100 py-2">Register</button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">Already have an account?</small><br>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 mt-2">Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>