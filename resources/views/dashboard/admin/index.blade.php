@extends('dashboard.layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <div class="row">
        <h4 class="mt-4">Bienvenue {{ Auth::user()->name ?? '' }}</h4>
    </div>

    <div class="row mt-4">
        <!-- Exemple de cartes résumé -->
        <div class="col-lg-4 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold">Total Utilisateurs</h5>
                    <h3>{{ \App\Models\User::count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold">Total Tâches</h5>
                    <h3>{{ \App\Models\Task::count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold">Total Catégories</h5>
                    <h3>{{ \App\Models\Category::count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des dernières tâches -->
    <div class="row mt-4">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-4">Dernières Tâches</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Auteur</th>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <th>Priorité</th>
                                    <th>Date de création</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(\App\Models\Task::with('user')->latest()->take(5)->get() as $task)
                                    <tr>
                                        <td>{{ $task->id }}</td>
                                        <td>{{ $task->user->name ?? 'Inconnu' }}</td>
                                        <td>{{ $task->title }}</td>
                                        <td>{{ Str::limit($task->description, 30) }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($task->priority == 'high') bg-danger 
                                                @elseif($task->priority == 'medium') bg-warning 
                                                @else bg-success 
                                                @endif
                                                rounded-3 fw-semibold">
                                                {{ ucfirst($task->priority) }}
                                            </span>
                                        </td>
                                        <td>{{ $task->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Aucune tâche trouvée</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-end">
                        <a href="{{ route('dashboard.admin.tasks.index') }}" class="btn btn-primary btn-sm">
                            Voir toutes les tâches
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
