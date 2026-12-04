@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('students.index') }}" class="btn btn-sm btn-secondary mb-3">← Back</a>

    <div class="card p-4">
        <h4 class="fw-bold mb-3">Add New Student</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="e.g. Ronald Vincent Ramirez" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="e.g. ronald@example.com" required>
            </div>

            <div class="mb-3">
                <label>Course</label>
                <input type="text" name="course" class="form-control" value="{{ old('course') }}" placeholder="e.g. BSIT, BSBA, BSCRIM" required>
            </div>

            <div class="mb-3">
                <label>Year Level</label>
                {{-- DAPAT year_level TO, HINDI year - DITO KA NAG-ERROR KANINA --}}
                <select name="year_level" class="form-control" required>
                    <option value="">Select Year Level</option>
                    <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                    <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                    <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                    <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
            </div>

            <button class="btn btn-primary">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection