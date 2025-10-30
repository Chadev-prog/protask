@extends('dashboard.layouts.users')
@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Mes tâches</h2>
        <a href="{{ route('dashboard.users.tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvelle tâche
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Description</th>
                        <th>Priorité</th>
                        <th>État</th>
                        <th>Date limite</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->category?->name ?? '—' }}</td>
                            <td>{{ $task->description }}</td>
                            <td>
                                @if($task->priority === 'high')
                                    <span class="badge bg-danger">Haute</span>
                                @elseif($task->priority === 'medium')
                                    <span class="badge bg-warning text-dark">Moyenne</span>
                                @else
                                    <span class="badge bg-secondary">Basse</span>
                                @endif
                            </td>
                            <td>
                                @if($task->status === 'done')
                                    <span class="badge bg-success">Terminée</span>
                                @elseif($task->status === 'in_progress')
                                    <span class="badge bg-info text-dark">En cours</span>
                                @else
                                    <span class="badge bg-secondary">À faire</span>
                                @endif
                            </td>
                            <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') : '—' }}</td>
                            <td>
                                <a href="{{ route('dashboard.users.tasks.edit', $task) }}" class="btn btn-sm btn-warning">
                                    <i class="ti ti-pencil"></i>
                                </a>
                                <form action="{{ route('dashboard.users.tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette tâche ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucune tâche trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
