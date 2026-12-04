<!DOCTYPE html>
<html>
<head>
    <title>Login - StockHub</title>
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
                    <small>Inventory Management System</small>
                </div>
                <div class="card-body p-4">
                    <h5 class="text-center mb-3">Login to your account</h5>

                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                        <button class="btn btn-dark w-100 py-2">Login</button>
                    </form>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StockHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h3 class="fw-bold text-center">StockHub</h3>
                <p class="text-muted text-center">Inventory Management System</p>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@stockhub.com" required autofocus>
                        @error('email')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        @error('password')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>

                    <button class="btn btn-dark w-100 py-2">Login</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Don't have an account?</small><br>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 mt-2">Create Account / Register</a>
                </div>

                <hr>
                <div class="text-center">
                    <small class="text-muted">Demo Account</small><br>
                    <small>Email: <b>admin@stockhub.com</b><br>Password: <b>password</b></small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
                    <div class="text-center mt-3">
                        <small class="text-muted">Don't have an account?</small><br>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 mt-2">Create Account / Register</a>
                    </div>

                    <p class="text-center text-muted mt-3 mb-0" style="font-size: 13px;">StockHub © 2026 - CC106 Project</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>