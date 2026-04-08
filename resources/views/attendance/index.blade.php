@extends('layouts.app')

@section('title', 'Gestion des Présences')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des Présences</h1>
        <a href="{{ route('attendances.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une présence
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Classe</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Remarques</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->student->full_name ?? '...' }}</td>
                        <td>{{ $attendance->class->name ?? '...' }}</td>
                        <td>{{ $attendance->date->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($attendance->status) }}</td>
                        <td>{{ $attendance->remarks ?? '-' }}</td>
                        <td>
                            <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
