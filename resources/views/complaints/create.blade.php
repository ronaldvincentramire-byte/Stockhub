@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Submit a Complaint</h2>
    <a href="{{ route('complaints.index') }}" class="btn btn-secondary mb-3">Back to List</a>
    <div class="card">
        <div class="card-body">
            <livewire:complaint-form />
        </div>
    </div>
</div>
@endsection