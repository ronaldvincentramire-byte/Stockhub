<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::search($request->search)
            ->latest()->paginate(10)->withQueryString();
        return view('students.index', ['students' => $students, 'search' => $request->search]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        
        $request->merge([
            'year_level' => $request->year_level ?? $request->year,
            'course' => $request->course ?? $request->program,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
        ]);
        $validated['user_id'] = auth()->id() ?? 1;
        $validated['year'] = $validated['year_level'];
        $validated['program'] = $validated['course'];
        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Student created!');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->merge([
            'year_level' => $request->year_level ?? $request->year,
            'course' => $request->course ?? $request->program,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
        ]);
        $validated['year'] = $validated['year_level'];
        $validated['program'] = $validated['course'];
        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Student updated!');
    }

    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted!');
    }
}