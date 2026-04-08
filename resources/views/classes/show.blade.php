@extends('layouts.app')

@section('title', 'Détail Classe')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">{{ $class->name }} ({{ $class->code }})</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Section :</strong> {{ $class->section ?? '-' }}</p>
            <p><strong>Capacité :</strong> {{ $class->capacity }}</p>
            <p><strong>Professeur :</strong> {{ $class->teacher->full_name ?? 'Non assigné' }}</p>
            <p><strong>Étudiants :</strong> {{ $class->students->count() }}</p>
            <a href="{{ route('classes.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection