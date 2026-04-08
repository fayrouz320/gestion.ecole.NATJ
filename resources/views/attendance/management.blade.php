@extends('layouts.school-layout')

@section('title', 'Gestion des présences')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="fas fa-calendar-check"></i> Gestion des présences</h2>
            <p class="text-muted">Suivez les présences par niveau et groupe</p>
        </div>
    </div>

    <div class="nav-hierarchy">
        <h5 class="mb-3"><i class="fas fa-layer-group"></i> Navigation par niveau</h5>

        <div class="mb-4">
            <h6 class="mb-2">🎨 Maternelle</h6>
            @foreach($levels->where('cycle', 'maternelle') as $level)
                <a href="{{ route('attendance.index', ['level_id' => $level->id]) }}" 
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
                        <a href="{{ route('attendance.index', ['level_id' => $level->id, 'group_id' => $group->id]) }}" 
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
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <div class="stat-number">{{ $statistics['present'] }}</div>
                <div class="text-muted">Présents</div>
                <div class="progress mt-2">
                    <div class="progress-bar bg-success" style="width: {{ $statistics['total'] ? ($statistics['present']/$statistics['total'])*100 : 0 }}%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                <div class="stat-number">{{ $statistics['absent'] }}</div>
                <div class="text-muted">Absents</div>
                <div class="progress mt-2">
                    <div class="progress-bar bg-danger" style="width: {{ $statistics['total'] ? ($statistics['absent']/$statistics['total'])*100 : 0 }}%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <div class="stat-number">{{ $statistics['late'] }}</div>
                <div class="text-muted">Retard</div>
                <div class="progress mt-2">
                    <div class="progress-bar bg-warning" style="width: {{ $statistics['total'] ? ($statistics['late']/$statistics['total'])*100 : 0 }}%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-percent fa-2x text-info mb-2"></i>
                <div class="stat-number">{{ $statistics['total'] ? number_format((($statistics['present'] + $statistics['late'])/$statistics['total'])*100, 1) : 0 }}%</div>
                <div class="text-muted">Taux de présence</div>
            </div>
        </div>
    </div>

    <div class="card fade-in">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div><i class="fas fa-edit"></i> Saisie des présences</div>
                <div>
                    <form method="GET" action="{{ route('attendance.index') }}" class="d-inline">
                        <input type="hidden" name="level_id" value="{{ $selectedLevel->id ?? '' }}">
                        <input type="hidden" name="group_id" value="{{ $selectedGroup->id ?? '' }}">
                        <div class="input-group">
                            <input type="date" name="date" class="form-control" value="{{ $selectedDate->format('Y-m-d') }}">
                            <button type="submit" class="btn btn-outline-primary"><i class="fas fa-calendar-day"></i> Changer date</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="date" value="{{ $selectedDate->format('Y-m-d') }}">
                <input type="hidden" name="class_id" value="{{ $selectedGroup->id ?? 1 }}">

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Étudiant</th>
                                <th>Matricule</th>
                                <th>Statut</th>
                                <th>Remarques</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $index => $student)
                            @php
                                $attendance = $student->attendances->first();
                                $currentStatus = $attendance ? $attendance->status : 'present';
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $student->full_name }}</strong><br>
                                    <small class="text-muted">{{ $student->group ? $student->group->full_name : '' }}</small>
                                </td>
                                <td>{{ $student->registration_number }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <label class="btn btn-sm btn-outline-success {{ $currentStatus == 'present' ? 'active' : '' }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="present" {{ $currentStatus == 'present' ? 'checked' : '' }}> <i class="fas fa-check"></i> Présent
                                        </label>
                                        <label class="btn btn-sm btn-outline-danger {{ $currentStatus == 'absent' ? 'active' : '' }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="absent" {{ $currentStatus == 'absent' ? 'checked' : '' }}> <i class="fas fa-times"></i> Absent
                                        </label>
                                        <label class="btn btn-sm btn-outline-warning {{ $currentStatus == 'late' ? 'active' : '' }}">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="late" {{ $currentStatus == 'late' ? 'checked' : '' }}> <i class="fas fa-clock"></i> Retard
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="remarks[{{ $student->id }}]" class="form-control form-control-sm" placeholder="Justification..." value="{{ $attendance ? $attendance->remarks : '' }}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Enregistrer les présences</button>
                </div>
            </form>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-calendar-check fa-4x text-muted mb-3"></i>
            <p class="text-muted">Aucun étudiant trouvé pour cette sélection</p>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.btn-group label').click(function() {
            $(this).siblings().removeClass('active');
            $(this).addClass('active');
        });
    });
</script>
@endpush