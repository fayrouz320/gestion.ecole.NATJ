@extends('layouts.app')

@section('title', 'Gestion des Notes')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1>📝 Gestion des Notes</h1>
            @if($selected_level)
                <h4>{{ $selected_level->full_name }} @if($selected_group) - Groupe {{ $selected_group->name }} @endif</h4>
            @endif
            <hr>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('filtered.grades.show') }}" class="row">
                        <div class="col-md-3">
                            <label>Niveau</label>
                            <select name="level_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Tous les niveaux --</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}" {{ $level_id == $level->id ? 'selected' : '' }}>{{ $level->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Groupe</label>
                            <select name="group_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Tous les groupes --</option>
                                @if($selected_level)
                                    @foreach($selected_level->groups as $group)
                                        <option value="{{ $group->id }}" {{ $group_id == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Matière</label>
                            <select name="subject_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Toutes les matières --</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ $subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary form-control">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <form method="POST" action="{{ route('filtered.grades.save') }}">
                @csrf
                <input type="hidden" name="level_id" value="{{ $level_id }}">
                <input type="hidden" name="group_id" value="{{ $group_id }}">
                <input type="hidden" name="subject_id" value="{{ $subject_id }}">
                
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4>Saisie des notes</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Type d'examen</label>
                                <select name="exam_type" class="form-control" required>
                                    <option value="Devoir 1">Devoir 1</option>
                                    <option value="Devoir 2">Devoir 2</option>
                                    <option value="Examen Semestre 1">Examen Semestre 1</option>
                                    <option value="Devoir 3">Devoir 3</option>
                                    <option value="Devoir 4">Devoir 4</option>
                                    <option value="Examen Semestre 2">Examen Semestre 2</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Date de l'examen</label>
                                <input type="date" name="exam_date" class="form-control" required>
                            </div>
                        </div>
                        
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom complet</th>
                                    <th>Niveau</th>
                                    <th>Groupe</th>
                                    <th>Note /20</th>
                                    <th>Remarques</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                <tr>
                                    <td>{{ $student->registration_number }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->level->full_name }}</td>
                                    <td>Groupe {{ $student->group->name }}</td>
                                    <td>
                                        <input type="number" name="grades[{{ $student->id }}][value]" class="form-control" step="0.5" min="0" max="20" required>
                                        <input type="hidden" name="grades[{{ $student->id }}][max]" value="20">
                                    </td>
                                    <td>
                                        <input type="text" name="grades[{{ $student->id }}][remarks]" class="form-control" placeholder="Remarques...">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save"></i> Enregistrer les notes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection