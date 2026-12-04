@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0">Products</h3>
        <p class="text-muted mb-0">Manage your inventory</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ New Product</a>
</div>

@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card p-3 mt-3">
    <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search product or SKU..." value="{{ $search ?? request('search') }}">
        <button type="submit" class="btn btn-dark">Search</button>
        @if(request('search'))
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Clear</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>SKU</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="fw-semibold text-decoration-none">
                                {{ $product->name }}
                            </a>
                            @if(!empty($product->description))
                                <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($product->description, 40) }}</small>
                            @endif
                        </td>
                        <td>{{ $product->category->name ?? 'No Category' }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>₱{{ number_format($product->price, 2) }}</td>
                        <td>
                            @if($product->quantity <= 5)
                                <span class="badge bg-danger">{{ $product->quantity }} LOW</span>
                            @else
                                <span class="badge bg-success">{{ $product->quantity }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm text-white">View</a>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete {{ $product->name }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <p class="text-muted mb-2">No products found.</p>
                            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">+ Add your first product</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($products, 'links'))
        {{ $products->links() }}
    @endif
</div>
@endsection