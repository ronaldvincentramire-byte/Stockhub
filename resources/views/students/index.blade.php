@extends('layouts.app')
@section('content')
<div class="container"><div class="d-flex justify-content-between mb-3"><h2 class="fw-bold">Students</h2><a href="{{ route('students.create') }}" class="btn btn-primary">+ New Student</a></div>
<x-search-form :search="$search ?? null" :route="route('students.index')" placeholder="Search student..." />
<div class="card"><div class="card-body p-0"><table class="table mb-0"><thead><tr><th>Name</th><th>Email</th><th>Course</th><th>Year</th><th>Actions</th></tr></thead><tbody>
@forelse($students as $s)<tr><td>{{ $s->name }}</td><td>{{ $s->email }}</td><td>{{ $s->course }}</td><td>{{ $s->year_level }}</td><td><a href="{{ route('students.show',$s->id) }}" class="btn btn-sm btn-info">View</a> <a href="{{ route('students.edit',$s->id) }}" class="btn btn-sm btn-warning">Edit</a><form action="{{ route('students.destroy',$s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="5" class="text-center py-5"><div style="font-size:48px">🎓</div><h5>No students found</h5><p class="text-muted">@if($search) No results for "{{ $search }}". @else No students yet. @endif</p><a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a></td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $students->links() }}</div></div>
@endsection