@extends('layouts.app')

@section('content')
<h3 class="fw-bold">Add New Product</h3>
<p class="text-muted">Fill in product details</p>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>May mali sa form:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card p-4 mt-3">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Product Name *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ex: Ballpen Black" required>
            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Category *</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label>SKU *</label>
                <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku') }}" placeholder="Ex: OFF-001" required>
                @error('sku')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Price (₱) *</label>
                <input type="number" name="price" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="0.00" required>
                @error('price')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label>Quantity *</label>
                <input type="number" name="quantity" min="0" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 0) }}" required>
                @error('quantity')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Optional description...">{{ old('description') }}</textarea>
        </div>

        <button class="btn btn-primary">Save Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection