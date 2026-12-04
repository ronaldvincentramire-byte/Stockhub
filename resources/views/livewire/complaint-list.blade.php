<div>
    @if($complaints->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($complaints as $complaint)
                        <tr>
                            <td>{{ $complaint->id }}</td>
                            <td>{{ $complaint->student ? $complaint->student->name : 'Unknown' }}</td>
                            <td>{{ $complaint->title }}</td>
                            <td>{{ $complaint->description }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $complaint->status }}</span></td>
                            <td>{{ $complaint->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $complaints->links() }}</div>
    @else
        <div class="alert alert-info">No complaints yet. <a href="{{ route('complaints.create') }}">Create one now</a>.</div>
    @endif
</div>