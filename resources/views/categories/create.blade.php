@extends('layouts.app')
@section('content')
<div class="container"><h2>Create Category</h2><div class="card"><div class="card-body">
<form action="{{ route('categories.store') }}" method="POST">@csrf
<div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
<button type="submit" class="btn btn-primary">Save Category</button><a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div></div>
@endsection