@extends('layouts.app')
@section('content')
<div class="container"><h2>Edit Category</h2><div class="card"><div class="card-body">
<form action="{{ route('categories.update', $category->id) }}" method="POST">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea></div>
<button type="submit" class="btn btn-primary">Update Category</button><a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div></div>
@endsection