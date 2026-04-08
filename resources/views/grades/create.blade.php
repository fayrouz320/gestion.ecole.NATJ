@extends('layouts.app')

@section('title', 'Ajouter une note')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Ajouter une note</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('grades.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Étudiant</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">Choisir</option>
                        @foreach(App\Models\Student::all() as $student)
                        <option value="{{ $student->id }}">{{ $student->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Matière</label>
                    <select name="subject_id" class="form-control" required>
                        <option value="">Choisir</option>
                        @foreach(App\Models\Subject::all() as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Enseignant</label>
                    <select name="teacher_id" class="form-control" required>
                        <option value="">Choisir</option>
                        @foreach(App\Models\Teacher::all() as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Note</label>
                    <input type="number" step="0.01" min="0" max="20" name="grade" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Note max</label>
                    <input type="number" step="0.01" min="1" name="max_grade" class="form-control" value="20" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type d'examen</label>
                    <input type="text" name="exam_type" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date d'examen</label>
                    <input type="date" name="exam_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Remarques</label>
                    <textarea name="remarks" class="form-control"></textarea>
                </div>
                <button class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection