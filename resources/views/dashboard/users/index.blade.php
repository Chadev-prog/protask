@extends('dashboard.layouts.users')
@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <!-- Message de bienvenue -->
    <div class="row">
        <h4 class="mt-4">Bienvenue {{ Auth::user()->name ?? '' }}</h4>
        <p class="text-muted">Voici un aperçu de vos activités récentes.</p>
    </div>

    <!-- Cartes résumé (infos personnelles) -->
    <div class="row mt-4">
        <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4 text-center">
                    <h5 class="card-title fw-semibold">Mes Tâches</h5>
                    <h3>{{ \App\Models\Task::where('user_id', Auth::id())->count() }}</h3>
                    <p class="text-muted mb-0">Total créées</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4 text-center">
                    <h5 class="card-title fw-semibold">Tâches en attente</h5>
                    <h3>{{ \App\Models\Task::where('user_id', Auth::id())->where('status','pending')->count() }}</h3>
                    <p class="text-muted mb-0">Non encore terminées</p>
                </div>
            </div>
        </div>
       
    </div>

    <!-- Tableau des dernières tâches de l'utilisateur -->
    <div class="row mt-4">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-4">Mes dernières tâches</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <th>Priorité</th>
                                    <th>Statut</th>
                                    <th>Date de création</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(\App\Models\Task::where('user_id', Auth::id())->latest()->take(5)->get() as $task)
                                    <tr>
                                        <td>{{ $task->id }}</td>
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
                                        <td>
                                            <span class="badge 
                                                @if($task->status == 'done') bg-success
                                                @elseif($task->status == 'pending') bg-warning
                                                @else bg-secondary
                                                @endif">
                                                {{ ucfirst($task->status) }}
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
                        <a href="{{ route('dashboard.users.tasks.index') }}" class="btn btn-primary btn-sm">
                            Voir toutes mes tâches
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection
