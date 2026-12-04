@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0">Categories</h3>
        <p class="text-muted mb-0">Group your products</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ New Category</a>
</div>

@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="card p-3 mt-3">
    <form method="GET" action="{{ route('categories.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search category..." value="{{ $search ?? request('search') }}">
        <button class="btn btn-dark">Search</button>
        @if(request('search'))
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Clear</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Owner</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td><a href="{{ route('categories.show', $cat->id) }}" class="fw-semibold text-decoration-none">{{ $cat->name }}</a></td>
                        <td>{{ $cat->description ?? '-' }}</td>
                        <td><span class="badge bg-secondary">{{ $cat->products->count() }} products</span></td>
                        <td>{{ $cat->user->name ?? 'Admin' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Delete {{ $cat->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4">No categories found. <a href="{{ route('categories.create') }}">Add one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $categories->links() }}
</div>
@endsection