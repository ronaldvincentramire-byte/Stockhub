@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('students.index') }}" class="btn btn-sm btn-secondary mb-3">← Back</a>

    <div class="card p-4">
        <h4 class="fw-bold mb-3">Edit Student</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" required>
            </div>

            <div class="mb-3">
                <label>Course</label>
                <input type="text" name="course" class="form-control" value="{{ old('course', $student->course ?? $student->program) }}" placeholder="e.g. BSIT" required>
            </div>

            <div class="mb-3">
                <label>Year Level</label>
                {{-- DITO YUNG FIX - name="year_level" DAPAT, HINDI name="year" --}}
                <select name="year_level" class="form-control" required>
                    <option value="">Select Year Level</option>
                    <option value="1st Year" {{ old('year_level', $student->year_level ?? $student->year) == '1st Year' ? 'selected' : '' }}>1st Year</option>
                    <option value="2nd Year" {{ old('year_level', $student->year_level ?? $student->year) == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                    <option value="3rd Year" {{ old('year_level', $student->year_level ?? $student->year) == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                    <option value="4th Year" {{ old('year_level', $student->year_level ?? $student->year) == '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
            </div>

            <button class="btn btn-primary">Update Student</button>
        </form>
    </div>
</div>
@endsection