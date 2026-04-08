@extends('layouts.app')

@section('title', 'Groupe ' . $group->full_name)

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Groupe {{ $group->full_name }}</h1>
    <p>Level : {{ $group->level->full_name }}</p>
    <p>{{ $group->students->count() }}/{{ $group->capacity }} étudiants</p>
    <p>Enseignants :
        @foreach($group->teachers as $teacher)
            <span class="badge bg-secondary">{{ $teacher->full_name }} ({{ $teacher->pivot->subject }})</span>
        @endforeach
    </p>
    <h3>Étudiants</h3>
    <ul>
        @foreach($group->students as $student)
            <li>{{ $student->full_name }}</li>
        @endforeach
    </ul>

    <h3>Présences aujourd'hui</h3>
    <ul>
        @foreach($attendances as $attendance)
            <li>{{ $attendance->student->full_name ?? '...' }} : {{ ucfirst($attendance->status) }}</li>
        @endforeach
    </ul>

    <a href="{{ route('school.structure') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection