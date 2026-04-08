@extends('layouts.app')

@section('title', 'Gestion des Présences')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1>📅 Gestion des Présences</h1>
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
                    <form method="GET" action="{{ route('filtered.attendance.show') }}" class="row">
                        <div class="col-md-4">
                            <label>Niveau</label>
                            <select name="level_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Tous les niveaux --</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}" {{ $level_id == $level->id ? 'selected' : '' }}>{{ $level->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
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
                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" value="{{ $date->format('Y-m-d') }}" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <form method="POST" action="{{ route('filtered.attendance.save') }}">
                @csrf
                <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
                <input type="hidden" name="level_id" value="{{ $level_id }}">
                <input type="hidden" name="group_id" value="{{ $group_id }}">
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Liste des présences du {{ $date->format('d/m/Y') }}</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom complet</th>
                                    <th>Niveau</th>
                                    <th>Groupe</th>
                                    <th>Statut</th>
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
                                        <select name="attendances[{{ $student->id }}]" class="form-control">
                                            <option value="present" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'present' ? 'selected' : '' }}>✅ Présent</option>
                                            <option value="absent" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'absent' ? 'selected' : '' }}>❌ Absent</option>
                                            <option value="late" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'late' ? 'selected' : '' }}>⏰ Retard</option>
                                            <option value="excused" {{ isset($attendances[$student->id]) && $attendances[$student->id]->status == 'excused' ? 'selected' : '' }}>📝 Excusé</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="remarks[{{ $student->id }}]" class="form-control" value="{{ $attendances[$student->id]->remarks ?? '' }}" placeholder="Remarques...">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save"></i> Enregistrer les présences
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection