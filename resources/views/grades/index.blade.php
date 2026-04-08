@extends('layouts.app')

@section('title', 'Gestion des Notes')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des Notes</h1>
        <a href="{{ route('grades.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter une note
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matière</th>
                        <th>Enseignant</th>
                        <th>Note</th>
                        <th>Date</th>
                        <th>Examen</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grades as $grade)
                    <tr>
                        <td>{{ $grade->student->full_name ?? '...' }}</td>
                        <td>{{ $grade->subject->name ?? '...' }}</td>
                        <td>{{ $grade->teacher->full_name ?? '...' }}</td>
                        <td>{{ $grade->grade }} / {{ $grade->max_grade }}</td>
                        <td>{{ $grade->exam_date->format('d/m/Y') }}</td>
                        <td>{{ $grade->exam_type }}</td>
                        <td>
                            <a href="{{ route('grades.edit', $grade) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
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
