@extends('layouts.app')
@section('content')
<h3 class="fw-bold">Product Details</h3>
<div class="card p-4 mt-3">
    <h4>{{ $product->name }}</h4>
    <p class="text-muted">SKU: {{ $product->sku }} | Category: {{ $product->category->name ?? 'N/A' }}</p>
    <hr>
    <p><b>Price:</b> ₱{{ number_format($product->price, 2) }}</p>
    <p><b>Quantity:</b> 
        @if($product->quantity <= 5)
            <span class="badge bg-danger">{{ $product->quantity }} LOW</span>
        @else
            <span class="badge bg-success">{{ $product->quantity }}</span>
        @endif
    </p>
    <p><b>Created:</b> {{ $product->created_at->format('Y-m-d H:i') }}</p>
    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection