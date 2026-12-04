@section('content')
<div class="container-fluid">
    <h2>My Complaints</h2>
    <a href="{{ route('complaints.create') }}" class="btn btn-primary mb-3">New Complaint</a>
    <div class="card"><div class="card-body">
        @if(session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($complaints->isEmpty())
            <div class="text-center py-4 text-muted">No complaints found. Click New Complaint to create one.</div>
        @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>Control No.</th><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($complaints as $c)
                    <tr>
                        <td>{{ $c->control_number }}</td>
                        <td>{{ $c->title }}</td>
                        <td>{{ $c->category }}</td>
                        <td><span class="badge bg-warning">{{ $c->status }}</span></td>
                        <td><button wire:click="delete({{ $c->id }})" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div></div>
</div>
@endsection
