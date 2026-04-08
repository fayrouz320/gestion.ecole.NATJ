@extends('layouts.app')

@section('title', 'Détail étudiant')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Détail de l'étudiant</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h4>{{ $student->full_name }}</h4>
            <p>Email: {{ $student->email }}</p>
            <p>Téléphone: {{ $student->phone }}</p>
            <p>Classe: {{ $student->class->name ?? 'Non assigné' }}</p>
            <p>Inscription: {{ $student->enrollment_date->format('d/m/Y') }}</p>
            <p>Statut: {{ $student->status }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Présences</div>
                <div class="card-body">
                    <ul>
                        @foreach($student->attendances as $attendance)
                        <li>{{ $attendance->date->format('d/m/Y') }} - {{ ucfirst($attendance->status) }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Notes</div>
                <div class="card-body">
                    <ul>
                        @foreach($student->grades as $grade)
                        <li>{{ $grade->subject->name ?? 'Sans matière' }}: {{ $grade->grade }}/{{ $grade->max_grade }} ({{ $grade->exam_type }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-4">Retour</a>
</div>
@endsection
