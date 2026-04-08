@extends('layouts.app')

@section('title', 'Ajouter présence')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Ajouter une présence</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('attendances.store') }}" method="POST">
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
                    <label class="form-label">Classe</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">Choisir</option>
                        @foreach(App\Models\ClassModel::all() as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-control" required>
                        <option value="present">Présent</option>
                        <option value="absent">Absent</option>
                        <option value="late">Retard</option>
                        <option value="excused">Excusé</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Remarques</label>
                    <textarea name="remarks" class="form-control"></textarea>
                </div>
                <button class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection