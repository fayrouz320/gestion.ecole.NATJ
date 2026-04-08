@extends('layouts.school-layout')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <h1 class="display-4">Bienvenue au Groupe Scolaire NATIJ</h1>
                    <p class="lead">Berrechid, Maroc - Année scolaire 2025/2026</p>
                    <hr class="my-2 bg-white">
                    <p>Gérez facilement vos étudiants, leurs présences et leurs notes</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                    <h6 class="text-uppercase text-muted">Total Étudiants</h6>
                    <h2 class="fw-bold">{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <i class="fas fa-chalkboard-teacher fa-2x text-danger mb-2"></i>
                    <h6 class="text-uppercase text-muted">Total Enseignants</h6>
                    <h2 class="fw-bold">{{ $totalTeachers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <i class="fas fa-school fa-2x text-success mb-2"></i>
                    <h6 class="text-uppercase text-muted">Total Classes</h6>
                    <h2 class="fw-bold">{{ $totalClasses }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <i class="fas fa-calendar-check fa-2x text-info mb-2"></i>
                    <h6 class="text-uppercase text-muted">Présents aujourd'hui</h6>
                    <h2 class="fw-bold">{{ $presentToday }}</h2>
                    <small class="text-muted">{{ $attendanceRate }}%</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Derniers étudiants inscrits</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Matricule</th>
                                <th>Nom complet</th>
                                <th>Classe</th>
                                <th>Date d'inscription</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentStudents as $student)
                            <tr>
                                <td>{{ $student->registration_number }}</td>
                                <td>{{ $student->full_name }}</td>
                                <td>{{ $student->class->name ?? 'Non assigné' }}</td>
                                <td>{{ $student->enrollment_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $student->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($student->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .card {
        transition: transform 0.3s;
        cursor: pointer;
    }
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
</style>
@endpush
