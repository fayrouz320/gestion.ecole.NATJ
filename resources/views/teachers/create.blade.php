@extends('layouts.app')

@section('title', 'Ajouter un enseignant')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Ajouter un enseignant</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('teachers.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Spécialisation</label>
                    <input type="text" name="specialization" class="form-control" value="{{ old('specialization') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qualification" class="form-control" value="{{ old('qualification') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date d'embauche</label>
                    <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}" required>
                </div>
                <button class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection