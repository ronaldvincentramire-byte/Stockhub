@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0">Dashboard</h3>
        <p class="text-muted">Welcome back! Here's what's happening in your inventory.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

{{-- 4 CARDS - DITO GALING YUNG 6 / 4 / 5 / 2 MO --}}
<div class="row mt-3">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white p-3">
            <small>Total Products</small>
            <h3 class="mb-0">{{ $totalProducts ?? 0 }}</h3>
            <small>All items in stock</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white p-3">
            <small>Total Categories</small>
            <h3 class="mb-0">{{ $totalCategories ?? 0 }}</h3>
            <small>Product categories</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning p-3">
            <small>Total Students</small>
            <h3 class="mb-0">{{ $totalStudents ?? 0 }}</h3>
            <small>Registered students</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white p-3">
            <small>Low Stock (≤ 5)</small>
            <h3 class="mb-0">{{ $lowStockCount ?? 0 }}</h3>
            <small>Needs restocking</small>
        </div>
    </div>
</div>


<div class="card p-3 mb-3 bg-light">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <small class="text-muted">Total Inventory Value</small>
            <h3 class="mb-0">₱{{ number_format($totalValue ?? 0, 2) }}</h3>
        </div>
        <div class="text-end">
            <small class="text-muted">Formula</small>
            <div>Price × Quantity</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card p-3 mb-3">
            <h5>Quick Actions</h5>
            <p class="text-muted">Manage your inventory quickly.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">View Products</a>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-primary btn-sm">View Categories</a>
                <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-primary btn-sm">Stock Movements</a>
                <a href="{{ route('students.index') }}" class="btn btn-outline-primary btn-sm">Students</a>
            </div>
        </div>

        <div class="card p-3">
            <h5>Low Stock Products</h5>
            @forelse($lowStockProducts ?? [] as $p)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $p->name }} ({{ $p->sku }})</span>
                    <span class="badge bg-danger">Qty: {{ $p->quantity }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No low stock products. Good job!</p>
            @endforelse
        </div>
    </div>

    <div class="col-md-5">
        
        <div class="card p-3 mb-3">
            <h5>Recent Stock Movements</h5>
            @forelse($recentMovements ?? [] as $m)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <div>
                        <div class="fw-semibold">{{ $m->product->name ?? 'Deleted Product' }}</div>
                        <small class="text-muted">{{ $m->notes ?? '-' }}</small>
                    </div>
                    <span class="badge {{ $m->type == 'IN' ? 'bg-success' : 'bg-danger' }}">{{ $m->type }} {{ $m->quantity }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No movements yet.</p>
            @endforelse
        </div>

        <div class="card p-3">
            <h5>System Info</h5>
            <div>App: <strong>StockHub</strong></div>
            <div>Status: <span class="badge bg-success">Running</span></div>
            <div>Port: <strong>8001</strong></div>
        </div>
    </div>
</div>
@endsection