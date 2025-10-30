@extends('dashboard.layouts.users')

@section('content')
<div class="container-fluid" style="margin-top:10px;">
    <h2>Nouvelle tâche</h2>

    <form action="{{ route('dashboard.users.tasks.store') }}" method="POST">
        @csrf

        <div class="row">
            <!-- Colonne gauche -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Titre *</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catégorie</label>
                    <select name="category_id" class="form-select">
                        <option value="">Selectionnez une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date limite</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control">
                </div>
            </div>

            <!-- Colonne droite -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Priorité</label>
                    <select name="priority" class="form-select">
                        <option value="low" @selected(old('priority') === 'low')>Basse</option>
                        <option value="medium" @selected(old('priority') === 'medium')>Moyenne</option>
                        <option value="high" @selected(old('priority') === 'high')>Haute</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select">
                        <option value="todo" @selected(old('status') === 'todo')>À faire</option>
                        <option value="in_progress" @selected(old('status') === 'in_progress')>En cours</option>
                        <option value="done" @selected(old('status') === 'done')>Terminée</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Description en pleine largeur -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('dashboard.users.tasks.index') }}" class="btn btn-light">Annuler</a>
    </form>
</div>
@endsection
