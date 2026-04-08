@extends('layouts.app')

@section('title', 'Gestion des Étudiants')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1>👨‍🎓 Gestion des Étudiants</h1>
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
                    <form method="GET" action="{{ route('filtered.students.show') }}" class="row g-3">
                        <div class="col-md-4">
                            <label>Niveau</label>
                            <select name="level_id" id="level_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Tous les niveaux --</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}" {{ $level_id == $level->id ? 'selected' : '' }}>{{ $level->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Groupe</label>
                            <select name="group_id" id="group_id" class="form-control" onchange="this.form.submit()">
                                <option value="">-- Tous les groupes --</option>
                                @if($selected_level)
                                    @foreach($selected_level->groups as $group)
                                        <option value="{{ $group->id }}" {{ $group_id == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Résultats ({{ $students->count() }} étudiants)</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Matricule</th>
                                <th>Nom complet</th>
                                <th>Classe</th>
                                <th>Niveau</th>
                                <th>Groupe</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->registration_number }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->class->name ?? '-' }}</td>
                                    <td>{{ $student->level->full_name ?? '-' }}</td>
                                    <td>{{ $student->group->name ?? '-' }}</td>
                                    <td><span class="badge bg-{{ $student->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($student->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Aucun étudiant trouvé avec ces critères.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#level_id').change(function() {
            // adapt group options via AJAX exists with filtered.getGroups route
            var levelId = $(this).val();
            if (!levelId) {
                $('#group_id').html('<option value="">-- Tous les groupes --</option>');
                return;
            }
            $.post('{{ route('filtered.getGroups') }}', {
                level_id: levelId,
                _token: '{{ csrf_token() }}'
            }, function (data) {
                $('#group_id').html('<option value="">-- Tous les groupes --</option>' + data);
                $('#group_id').val('{{ $group_id ?? '' }}');
            });
        });
    });
</script>
@endpush