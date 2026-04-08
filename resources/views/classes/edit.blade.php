@extends('layouts.app')

@section('title', 'Modifier une classe')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Modifier une classe</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('classes.update', $class) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $class->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Code</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code', $class->code) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Section</label>
                    <input type="text" name="section" class="form-control" value="{{ old('section', $class->section) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Capacité</label>
                    <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $class->capacity) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Professeur chef</label>
                    <select name="teacher_id" class="form-control">
                        <option value="">Aucun</option>
                        @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ old('teacher_id', $class->teacher_id) == $teacher->id ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('classes.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection