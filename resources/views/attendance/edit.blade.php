@extends('layouts.app')

@section('title', 'Modifier présence')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Modifier une présence</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('attendances.update', $attendance) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Étudiant</label>
                    <select name="student_id" class="form-control" required>
                        @foreach(App\Models\Student::all() as $student)
                        <option value="{{ $student->id }}" {{ $attendance->student_id == $student->id ? 'selected' : '' }}>{{ $student->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Classe</label>
                    <select name="class_id" class="form-control" required>
                        @foreach(App\Models\ClassModel::all() as $class)
                        <option value="{{ $class->id }}" {{ $attendance->class_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $attendance->date->format('Y-m-d') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-control" required>
                        @foreach(['present' => 'Présent', 'absent' => 'Absent', 'late' => 'Retard', 'excused' => 'Excusé'] as $v => $label)
                            <option value="{{ $v }}" {{ $attendance->status == $v ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Remarques</label>
                    <textarea name="remarks" class="form-control">{{ $attendance->remarks }}</textarea>
                </div>
                <button class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection