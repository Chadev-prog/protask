@extends('dashboard.layouts.admin')

@section('content')
<div class="container-fluid" style="margin-top:10px;">
    <h2 class="mb-4">Modifier la tâche</h2>

    <form action="{{ route('dashboard.users.tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Colonne gauche -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de la tâche</label>
                    <input type="text" name="title" id="title" class="form-control" 
                           value="{{ old('title', $task->title) }}" required>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Catégorie</label>
                    <select name="category_id" id="category_id" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Nouveau champ priorité -->
                <div class="mb-3">
                    <label for="priority" class="form-label">Priorité</label>
                    <select name="priority" id="priority" class="form-select">
                        <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Basse</option>
                        <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Moyenne</option>
                        <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>Haute</option>
                    </select>
                </div>
            </div>

            <!-- Colonne droite -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="due_date" class="form-label">Date d’échéance</label>
                    <input type="date" name="due_date" id="due_date" class="form-control"
                           value="{{ old('due_date', $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}">
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>À faire</option>
                        <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>En cours</option>
                        <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Terminée</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Description en pleine largeur -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $task->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('dashboard.users.tasks.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
