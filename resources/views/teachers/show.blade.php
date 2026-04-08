@extends('layouts.app')

@section('title', 'Détail Enseignant')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">{{ $teacher->full_name }}</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Email : </strong>{{ $teacher->email }}</p>
            <p><strong>Téléphone : </strong>{{ $teacher->phone }}</p>
            <p><strong>Spécialisation : </strong>{{ $teacher->specialization }}</p>
            <p><strong>Qualification : </strong>{{ $teacher->qualification }}</p>
            <p><strong>Date d'embauche : </strong>{{ $teacher->hire_date->format('d/m/Y') }}</p>
            <p><strong>Statut : </strong>{{ ucfirst($teacher->status) }}</p>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
@endsection