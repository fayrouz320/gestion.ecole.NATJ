@extends('layouts.app')

@section('title', 'Détail présence')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Détail présence</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Étudiant :</strong> {{ $attendance->student->full_name ?? 'Non trouvé' }}</p>
            <p><strong>Classe :</strong> {{ $attendance->class->name ?? 'Non trouvé' }}</p>
            <p><strong>Date :</strong> {{ $attendance->date->format('d/m/Y') }}</p>
            <p><strong>Statut :</strong> {{ ucfirst($attendance->status) }}</p>
            <p><strong>Remarques :</strong> {{ $attendance->remarks ?? '-' }}</p>
            <a href="{{ route('attendance.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection