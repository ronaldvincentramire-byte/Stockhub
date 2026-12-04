@extends('layouts.app')
@section('content')
<div class="container"><div class="d-flex justify-content-between mb-3"><h2 class="fw-bold">Stock Movements</h2><a href="{{ route('stock-movements.create') }}" class="btn btn-primary">+ New Movement</a></div>
<x-search-form :search="$search ?? null" :route="route('stock-movements.index')" placeholder="Search product..." />
<div class="card"><div class="card-body p-0"><table class="table table-striped mb-0"><thead><tr><th>Product</th><th>Type</th><th>Qty</th><th>Notes</th><th>Date</th><th>Action</th></tr></thead><tbody>
@forelse($movements as $m)
<tr><td>{{ $m->product->name ?? 'Deleted Product' }}</td><td><span class="badge bg-{{ $m->type=='in'?'success':'danger' }}">{{ strtoupper($m->type) }}</span></td><td>{{ $m->type=='in'?'+':'-' }}{{ $m->quantity }}</td><td>{{ $m->notes ?? '-' }}</td><td>{{ $m->created_at->format('Y-m-d H:i') }}</td><td><a href="{{ route('stock-movements.show',$m->id) }}" class="btn btn-sm btn-info">View</a><form action="{{ route('stock-movements.destroy',$m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
@empty
<tr><td colspan="6" class="text-center py-5"><div style="font-size:48px">📦</div><h5>No stock movements yet</h5><p class="text-muted">@if($search) No results for "{{ $search }}". @else No movements yet. @endif</p><a href="{{ route('stock-movements.create') }}" class="btn btn-primary">+ Add Movement</a></td></tr>
@endforelse
</tbody></table></div></div><div class="mt-3">{{ $movements->links() }}</div></div>
@endsection