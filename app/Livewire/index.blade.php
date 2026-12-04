@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>All Complaints</h2>
        <a href="{{ route('complaints.create') }}" class="btn btn-primary">+ New Complaint</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <livewire:complaint-list />
</div>
@endsection