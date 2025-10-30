@extends('dashboard.layouts.admin')

@section('content')
<div class="container-fluid" style="margin-top:10px;">
    <h2 class="mb-4"> Liste des catégories </h2>

    <!-- ✅ Messages flash -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
    <!-- ✅ Fin Messages flash -->

 <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Slug</th>
                <th>Couleur</th>
                <th>Description</th>
                <th>Visibilité</th>
                <th>Auteur</th>
                <th>Date de création</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td><span class="badge bg-secondary">{{ $category->slug }}</span></td>
                    <td>
                        @if($category->color)
                            <span class="badge" style="background-color: {{ $category->color }};">{{ $category->color }}</span>
                        @else
                            <span class="text-muted">Aucune</span>
                        @endif
                    </td>
                    <td>{{ $category->description ?? '—' }}</td>
                    <td>
                        @if($category->is_public)
                            <span class="badge bg-success">Publique</span>
                        @else
                            <span class="badge bg-danger">Privée</span>
                        @endif
                    </td>
                    <td>{{ $category->user->name ?? 'Inconnu' }}</td>
                    <td>{{ $category->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Aucune catégorie trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
