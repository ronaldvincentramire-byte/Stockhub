@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-secondary mb-3">← Back</a>

    <div class="card p-4">
        <h3 class="fw-bold mb-3">Stock Movement Details</h3>

        <table class="table table-bordered">
            <tr>
                <th style="width: 30%">Product</th>
                <td>{{ $stockMovement->product->name ?? 'Deleted Product' }}</td>
            </tr>
            <tr>
                <th>Type</th>
                <td>
                    <span class="badge {{ $stockMovement->type == 'IN' ? 'bg-success' : 'bg-danger' }}">
                        {{ $stockMovement->type }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Quantity</th>
                <td>{{ $stockMovement->type == 'IN' ? '+' : '-' }}{{ $stockMovement->quantity }}</td>
            </tr>
            <tr>
                <th>Notes</th>
                <td>{{ $stockMovement->notes ?? '-' }}</td>
            </tr>
            <tr>
                <th>Date</th>
                <td>{{ $stockMovement->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            <tr>
                <th>Recorded By</th>
                <td>{{ $stockMovement->user->name ?? 'Admin' }}</td>
            </tr>
        </table>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('stock-movements.index') }}" class="btn btn-primary">Back to List</a>
            <form action="{{ route('stock-movements.destroy', $stockMovement->id) }}" method="POST" onsubmit="return confirm('Delete this movement? Stock will be restored.')">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection