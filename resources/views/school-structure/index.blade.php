@extends('layouts.app')

@section('title', 'Structure de l\'École NATIJ')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-4">🏫 Groupe Scolaire NATIJ</h1>
            <p class="lead">Berrechid, Maroc | Année Scolaire 2025/2026</p>
            <hr>
        </div>
    </div>
    
    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Étudiants</h5>
                    <h2>{{ $statistics['total_students'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Enseignants</h5>
                    <h2>{{ $statistics['total_teachers'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Groupes</h5>
                    <h2>{{ $statistics['total_groups'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Présents Aujourd'hui</h5>
                    <h2>{{ $statistics['present_today'] }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Structure par Cycle -->
    <div class="row">
        <!-- Maternelle avec nouveau style -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #FFB6C1 0%, #FF69B4 100%); color: white;">
                    <h3>🎨 Cycle Maternelle</h3>
                    <small>{{ $statistics['maternelle_students'] }} étudiants</small>
                </div>
                <div class="card-body">
                    @foreach($levels->where('cycle', 'maternelle') as $level)
                        <div class="mb-4">
                            <h4>{{ $level->full_name }} ({{ $level->name }})</h4>
                            @foreach($level->groups as $group)
                                <div class="card mb-2">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Groupe {{ $group->name }}</strong><br>
                                                <small>{{ $group->students->count() }}/{{ $group->capacity }} étudiants</small>
                                            </div>
                                            <div>
                                                <span class="badge bg-info">
                                                    Enseignant: {{ $group->teachers->first()->full_name ?? 'Non assigné' }}
                                                </span>
                                                <a href="{{ route('school.group', $group) }}" class="btn btn-sm btn-primary ml-2">
                                                    Voir détails
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Primaire -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h3>📚 Cycle Primaire</h3>
                    <small>{{ $statistics['primaire_students'] }} étudiants</small>
                </div>
                <div class="card-body">
                    @foreach($levels->where('cycle', 'primaire') as $level)
                        <div class="mb-4">
                            <h4>{{ $level->full_name }} ({{ $level->name }})</h4>
                            <div class="row">
                                @foreach($level->groups as $group)
                                    <div class="col-md-6 mb-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>Groupe {{ $group->name }}</strong><br>
                                                        <small>{{ $group->students->count() }}/{{ $group->capacity }} étudiants</small>
                                                    </div>
                                                    <div>
                                                        <a href="{{ route('school.group', $group) }}" class="btn btn-sm btn-outline-primary">
                                                            Détails
                                                        </a>
                                                    </div>
                                                </div>
                                                <hr class="my-2">
                                                <small class="text-muted">
                                                    Enseignants: 
                                                    @foreach($group->teachers as $teacher)
                                                        <span class="badge bg-secondary">{{ $teacher->full_name }}</span>
                                                    @endforeach
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-pink {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .card-header {
        border-radius: 15px 15px 0 0 !important;
    }
    .card {
        transition: transform 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endpush