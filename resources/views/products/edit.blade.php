@extends('layouts.app')
@section('content')
<div class="container"><h2>Edit Product</h2><div class="card"><div class="card-body">
<form action="{{ route('products.update', $product->id) }}" method="POST">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Category *</label><select name="category_id" class="form-select" required>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $product->category_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required></div>
<div class="mb-3"><label class="form-label">SKU *</label><input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control" required></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Price *</label><input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Quantity *</label><input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" class="form-control" required></div></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea></div>
<div class="mb-3"><label class="form-label">Status *</label><select name="status" class="form-select"><option value="active" {{ $product->status=='active'?'selected':'' }}>Active</option><option value="inactive" {{ $product->status=='inactive'?'selected':'' }}>Inactive</option></select></div>
<button type="submit" class="btn btn-primary">Update Product</button><a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div></div>
@endsection