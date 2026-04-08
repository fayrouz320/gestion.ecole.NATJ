<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['student', 'subject', 'teacher'])->get();
        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        $students = Student::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('grades.create', compact('students', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'grade' => 'required|numeric|min:0',
            'max_grade' => 'required|numeric|min:1',
            'exam_type' => 'required|string|max:255',
            'exam_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        Grade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Note enregistrée.');
    }

    public function show(Grade $grade)
    {
        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $students = Student::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        return view('grades.edit', compact('grade', 'students', 'subjects', 'teachers'));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'grade' => 'required|numeric|min:0',
            'max_grade' => 'required|numeric|min:1',
            'exam_type' => 'required|string|max:255',
            'exam_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Note mise à jour.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Note supprimée.');
    }
}
