@extends('layouts.app')

@section('title', 'Détail Note')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Détail note</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Étudiant :</strong> {{ $grade->student->full_name ?? 'Non trouvé' }}</p>
            <p><strong>Matière :</strong> {{ $grade->subject->name ?? 'Non trouvé' }}</p>
            <p><strong>Enseignant :</strong> {{ $grade->teacher->full_name ?? 'Non trouvé' }}</p>
            <p><strong>Note :</strong> {{ $grade->grade }} / {{ $grade->max_grade }}</p>
            <p><strong>Type :</strong> {{ $grade->exam_type }}</p>
            <p><strong>Date :</strong> {{ $grade->exam_date->format('d/m/Y') }}</p>
            <p><strong>Remarques :</strong> {{ $grade->remarks ?? '-' }}</p>
            <a href="{{ route('grades.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection