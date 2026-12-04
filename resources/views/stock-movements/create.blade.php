@extends('layouts.app')
@section('content')
<div class="container"><h2 class="fw-bold">New Stock Movement</h2>
<div class="card p-4">
<form action="{{ route('stock-movements.store') }}" method="POST">@csrf
<div class="mb-3"><label>Product</label>
<select name="product_id" class="form-select" required>
<option value="">-- Select Product --</option>
@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} (Stock: {{ $p->quantity }})</option>@endforeach
</select></div>
<div class="mb-3"><label>Type</label>
<select name="type" class="form-select" required>
<option value@extends('layouts.app')

@section('content')
<h3 class="fw-bold">New Stock Movement</h3>
<p class="text-muted">Add IN or OUT stock for a product</p>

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
    <form action="{{ route('stock-movements.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Product *</label>
            <select name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                <option value="">-- Select Product --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }} (Stock: {{ $p->quantity }} pcs)
                    </option>
                @endforeach
            </select>
            @error('product_id')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Type *</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="IN" {{ old('type') == 'IN' ? 'selected' : '' }}>IN - Restock / Add</option>
                    <option value="OUT" {{ old('type') == 'OUT' ? 'selected' : '' }}>OUT - Sold / Used</option>
                </select>
                @error('type')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label>Quantity *</label>
                <input type="number" name="quantity" min="1" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" required>
                @error('quantity')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label>Notes</label>
            <input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes') }}" placeholder="Ex: Restocked from supplier - Dec 4">
            @error('notes')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <button class="btn btn-primary">Save Movement</button>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection="in">STOCK IN (+)</option>
<option value="out">STOCK OUT (-)</option>
</select></div>
<div class="mb-3"><label>Quantity</label><input type="number" name="quantity" min="1" class="form-control" required></div>
<div class="mb-3"><label>Notes</label><textarea name="notes" class="form-control" placeholder="Optional"></textarea></div>
<button class="btn btn-primary">Save Movement</button>
<a href="{{ route('stock-movements.index') }}" class="btn btn-secondary">Back</a>
</form></div></div>
@endsection