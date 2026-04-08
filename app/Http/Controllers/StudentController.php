<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('class')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'required|date',
            'address' => 'nullable|string|max:255',
            'registration_number' => 'required|unique:students,registration_number',
            'class_id' => 'required|exists:classes,id',
            'enrollment_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Étudiant créé avec succès.');
    }

    public function show(Student $student)
    {
        $student->load('class', 'attendances', 'grades');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassModel::all();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'required|date',
            'address' => 'nullable|string|max:255',
            'registration_number' => 'required|unique:students,registration_number,' . $student->id,
            'class_id' => 'required|exists:classes,id',
            'enrollment_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Étudiant mis à jour avec succès.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Étudiant supprimé avec succès.');
    }
}
