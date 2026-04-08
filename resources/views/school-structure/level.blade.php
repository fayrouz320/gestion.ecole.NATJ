@extends('layouts.app')

@section('title', 'Niveau ' . $level->full_name)

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Niveau {{ $level->full_name }} ({{ $level->name }})</h1>
    <p>Cycle : {{ $level->cycle }}</p>
    <p>Étudiants : {{ $level->student_count }}</p>

    <div class="row">
        @foreach($level->groups as $group)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Groupe {{ $group->name }}</h5>
                        <p>{{ $group->students->count() }}/{{ $group->capacity }} étudiants</p>
                        <a href="{{ route('school.group', $group) }}" class="btn btn-sm btn-primary">Voir groupe</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <a href="{{ route('school.structure') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection