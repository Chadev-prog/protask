@extends('dashboard.layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
      
       <h2 class="mb-4" style="margin-top:100px;">Liste des utilisateurs</h2>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Auteur</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Date de création</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <!-- Numéro auto-incrémenté -->
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $task->user->name ?? 'Inconnu' }}</td>
                                <td>{{ $task->title }}</td>
                                <td class="text-truncate" style="max-width: 200px;">
                                    {{ $task->description ?? '—' }}
                                </td>
                                <td>{{ $task->created_at->format('d/m/Y H:i') }}</td>
                               
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Aucune tâche disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
