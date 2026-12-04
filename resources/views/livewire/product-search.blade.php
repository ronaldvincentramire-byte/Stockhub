<div>
    <input wire:model.live="search" type="text" class="form-control mb-3" placeholder="Live search product...">
    <table class="table table-striped">
        @forelse($products as $p)
            <tr><td>{{ $p->name }}</td><td>{{ $p->sku }}</td><td>₱{{ number_format($p->price,2) }}</td><td>{{ $p->quantity }}</td></tr>
        @empty
            <tr><td colspan="4" class="text-center">No products found.</td></tr>
        @endforelse
    </table>
    {{ $products->links() }}
</div>