@extends('layouts.school-layout')

@section('title', 'Gestion des notes')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-star"></i> Gestion des notes</h2>
            <p class="text-muted">Sélectionnez un niveau et un groupe pour gérer les notes</p>
        </div>
    </div>

    <div class="nav-hierarchy">
        <h5 class="mb-3"><i class="fas fa-chart-line"></i> Navigation par niveau</h5>

        <div class="mb-4">
            <h6 class="mb-2">🎨 Maternelle</h6>
            @foreach($levels->where('cycle', 'maternelle') as $level)
                <a href="{{ route('grades.index', ['level_id' => $level->id]) }}" 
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
                        <a href="{{ route('grades.index', ['level_id' => $level->id, 'group_id' => $group->id]) }}" 
                           class="group-badge {{ $selectedGroup && $selectedGroup->id == $group->id ? 'active' : '' }}">
                            Groupe {{ $group->name }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    @if($students->count() > 0)
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                <div class="stat-number">{{ $statistics['total_students'] }}</div>
                <div class="text-muted">Total étudiants</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="fas fa-chart-line fa-2x text-success mb-2"></i>
                <div class="stat-number">{{ number_format($statistics['average_grade'], 2) }}/20</div>
                <div class="text-muted">Moyenne générale</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="fas fa-trophy fa-2x text-warning mb-2"></i>
                <div class="stat-number">{{ $statistics['top_student']->full_name ?? 'N/A' }}</div>
                <div class="text-muted">Meilleur élève</div>
            </div>
        </div>
    </div>

    <div class="card fade-in">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-edit"></i> Saisie des notes
                </div>
                <div>
                    <span class="badge bg-info">{{ $selectedGroup ? $selectedGroup->full_name : ($selectedLevel ? $selectedLevel->full_name : 'Tous') }}</span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('grades.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Type d'examen</label>
                        <select name="exam_type" class="form-control" required>
                            <option value="DS1">Devoir Surveillé 1</option>
                            <option value="DS2">Devoir Surveillé 2</option>
                            <option value="Examen">Examen</option>
                            <option value="Composition">Composition</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Date de l'examen</label>
                        <input type="date" name="exam_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary form-control">
                            <i class="fas fa-save"></i> Enregistrer toutes les notes
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Étudiant</th>
                                @foreach($statistics['subjects'] as $subject)
                                    <th>{{ $subject }}</th>
                                @endforeach
                                <th>Observations</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr>
                                <td>
                                    <strong>{{ $student->full_name }}</strong><br>
                                    <small class="text-muted">{{ $student->registration_number }}</small>
                                </td>
                                @foreach($statistics['subjects'] as $subject)
                                    <td>
                                        <input type="number"
                                               name="grades[{{ $student->id }}][{{ $subject }}]"
                                               class="form-control grade-input"
                                               step="0.5"
                                               min="0"
                                               max="20"
                                               placeholder="0-20">
                                    </td>
                                @endforeach
                                <td>
                                    <input type="text"
                                           name="remarks[{{ $student->id }}]"
                                           class="form-control"
                                           placeholder="Remarques...">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-star fa-4x text-muted mb-3"></i>
            <p class="text-muted">Aucun étudiant trouvé pour cette sélection</p>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.grade-input').on('change', function() {
            let value = parseFloat($(this).val());
            if (value < 0) $(this).val(0);
            if (value > 20) $(this).val(20);
            if (isNaN(value)) $(this).val('');
        });
    });
</script>
@endpush