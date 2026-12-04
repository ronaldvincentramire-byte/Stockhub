@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard</h3>
        <small class="text-muted">Welcome back! Here's what's happening in your inventory.</small>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white"><div class="card-body">
            <small>Total Products</small><h2 class="fw-bold mb-0">{{ $totalProducts ?? 0 }}</h2>
            <small>All items in stock</small>
        </div></div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white"><div class="card-body">
            <small>Total Categories</small><h2 class="fw-bold mb-0">{{ $totalCategories ?? 0 }}</h2>
            <small>Product categories</small>
        </div></div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark"><div class="card-body">
            <small>Total Students</small><h2 class="fw-bold mb-0">{{ $totalStudents ?? 0 }}</h2>
            <small>Registered students</small>
        </div></div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white"><div class="card-body">
            <small>Low Stock ( ≤ 5 )</small><h2 class="fw-bold mb-0">{{ $lowStock ?? 0 }}</h2>
            <small>Needs restocking</small>
        </div></div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-3">
        <div class="card"><div class="card-body">
            <h5 class="fw-bold">Quick Actions</h5>
            <p class="text-muted">Manage your inventory quickly.</p>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary me-2">View Products</a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-success me-2">View Categories</a>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-warning me-2">Stock Movements</a>
            <a href="{{ route('students.index') }}" class="btn btn-outline-info">Students</a>
        </div></div>

        <div class="card mt-3"><div class="card-body">
            <h5 class="fw-bold">Low Stock Products</h5>
            @forelse($lowStockProducts ?? [] as $p)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $p->name }} <small class="text-muted">({{ $p->sku }})</small></span>
                    <span class="badge bg-danger">Qty: {{ $p->quantity }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No low stock products. Good!</p>
            @endforelse
        </div></div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card"><div class="card-body">
            <h5 class="fw-bold">System Info</h5>
            <p class="mb-1">App: <b>StockHub</b></p>
            <p class="mb-1">Status: <span class="badge bg-success">Running</span></p>
            <p class="mb-0">Port: <b>8001</b></p>
        </div></div>
    </div>
</div>
@endsection