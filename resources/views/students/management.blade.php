@extends('layouts.school-layout')

@section('title', 'Gestion des étudiants')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-users"></i> Gestion des étudiants</h2>
            <p class="text-muted">Sélectionnez un niveau et un groupe pour voir les étudiants</p>
        </div>
    </div>

    <div class="nav-hierarchy">
        <h5 class="mb-3"><i class="fas fa-graduation-cap"></i> Navigation par niveau</h5>

        <div class="mb-4">
            <h6 class="mb-2">🎨 Maternelle</h6>
            @foreach($levels->where('cycle', 'maternelle') as $level)
                <a href="{{ route('students.index', ['level_id' => $level->id]) }}" 
                   class="level-badge {{ $selectedLevel && $selectedLevel->id == $level->id ? 'active' : '' }}">
                    {{ $level->full_name }}
                </a>
            @endforeach
        </div>

        <div>
            <h6 class="mb-2">📚 Primaire</h6>
            @foreach($levels->where('cycle', 'primaire') as $level)
                <div class="mb-3">
                    <strong>{{ $level->full_name }} :</strong>
                    @foreach($level->groups as $group)
                        <a href="{{ route('students.index', ['level_id' => $level->id, 'group_id' => $group->id]) }}" 
                           class="group-badge {{ $selectedGroup && $selectedGroup->id == $group->id ? 'active' : '' }}">
                            Groupe {{ $group->name }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="card fade-in">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-list"></i> 
                    @if($selectedGroup)
                        Liste des étudiants - {{ $selectedGroup->level->full_name }} - Groupe {{ $selectedGroup->name }}
                    @elseif($selectedLevel)
                        Liste des étudiants - {{ $selectedLevel->full_name }}
                    @else
                        Liste des étudiants
                    @endif
                </div>
                <div>
                    <span class="badge bg-primary">Total: {{ $students->count() }} étudiants</span>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($students->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="studentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Matricule</th>
                                <th>Nom complet</th>
                                <th>Genre</th>
                                <th>Date naissance</th>
                                <th>Téléphone</th>
                                <th>Parents</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $student->registration_number }}</td>
                                <td>
                                    <strong>{{ $student->full_name }}</strong><br>
                                    <small class="text-muted">{{ $student->group ? $student->group->full_name : 'Non assigné' }}</small>
                                </td>
                                <td>
                                    @php
                                        $isMale = in_array(explode(' ', $student->first_name)[0], ['Mohammed', 'Ahmed', 'Youssef']);
                                    @endphp
                                    <span class="badge bg-{{ $isMale ? 'info' : 'warning' }}">
                                        <i class="fas fa-{{ $isMale ? 'mars' : 'venus' }}"></i>
                                        {{ $isMale ? 'Masculin' : 'Féminin' }}
                                    </span>
                                </td>
                                <td>{{ optional($student->birth_date)->format('d/m/Y') }}</td>
                                <td>{{ $student->phone }}</td>
                                <td>
                                    <small>{{ $student->parent_name ?? 'Non renseigné' }}<br>
                                    {{ $student->parent_phone ?? '' }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info btn-action" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning btn-action" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-action" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Aucun étudiant trouvé pour cette sélection</p>
                    <a href="{{ route('students.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter un étudiant
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#studentsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json'
            },
            pageLength: 25,
            order: [[2, 'asc']]
        });
    });
</script>
@endpush