@extends('layouts.app')

@section('title', 'Gestion par Niveau - ' . ucfirst($type))

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-4">
                @if($type == 'students')
                    👨‍🎓 Gestion des Étudiants
                @elseif($type == 'attendance')
                    📅 Gestion des Présences
                @elseif($type == 'grades')
                    📝 Gestion des Notes
                @endif
            </h1>
            <p class="lead">Sélectionnez un niveau et un groupe pour continuer</p>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Filtres de sélection</h4>
                </div>
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('filtered.' . $type . '.show') }}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="level_id" class="form-label">Niveau</label>
                                <select name="level_id" id="level_id" class="form-control" required>
                                    <option value="">-- Sélectionnez un niveau --</option>
                                    <optgroup label="Cycle Maternelle">
                                        @foreach($maternelle_levels as $level)
                                            <option value="{{ $level->id }}">{{ $level->full_name }} ({{ $level->name }})</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Cycle Primaire">
                                        @foreach($primaire_levels as $level)
                                            <option value="{{ $level->id }}">{{ $level->full_name }} ({{ $level->name }})</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="group_id" class="form-label">Groupe</label>
                                <select name="group_id" id="group_id" class="form-control" disabled required>
                                    <option value="">-- D'abord sélectionnez un niveau --</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-search"></i> Afficher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#level_id').change(function() {
            var level_id = $(this).val();
            if (level_id) {
                $.ajax({
                    url: "{{ route('filtered.getGroups') }}",
                    type: "POST",
                    data: {
                        level_id: level_id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        $('#group_id').prop('disabled', false);
                        $('#group_id').html(data);
                    }
                });
            } else {
                $('#group_id').prop('disabled', true);
                $('#group_id').html('<option value="">-- D\'abord sélectionnez un niveau --</option>');
            }
        });
    });
</script>
@endpush