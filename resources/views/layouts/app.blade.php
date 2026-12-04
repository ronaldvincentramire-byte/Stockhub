<!DOCTYPE html>
<html>
<head>
    <title>StockHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f4f9; }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,.2); }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">📦 StockHub</a>
        <div class="d-flex gap-3 align-items-center">
            <a class="text-white text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="text-white text-decoration-none" href="{{ route('products.index') }}">Products</a>
            <a class="text-white text-decoration-none" href="{{ route('categories.index') }}">Categories</a>
            <a class="text-white text-decoration-none" href="{{ route('stock-movements.index') }}">Stock</a>
            <a class="text-white text-decoration-none" href="{{ route('students.index') }}">Students</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>