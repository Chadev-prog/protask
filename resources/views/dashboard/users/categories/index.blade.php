@extends('dashboard.layouts.users')
@section('content')
<div class="container-fluid" style="margin-top:10px;">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">Mes catégories</h2>
        <a href="{{ route('dashboard.users.categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nouvelle catégorie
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
                        <th style="width:60px;">#</th>
                        <th>Nom</th>
                        <th>Couleur</th>
                        <th>Public</th>
                        <th>Date de création</th>
                        <th style="width:140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                @if($category->color)
                                    <span class="badge rounded-pill" style="background: {{ $category->color }};">&nbsp;&nbsp;&nbsp;</span>
                                    <small class="ms-2">{{ $category->color }}</small>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($category->is_public)
                                    <span class="badge bg-success">Oui</span>
                                @else
                                    <span class="badge bg-secondary">Non</span>
                                @endif
                            </td>
                            <td>{{ $category->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('dashboard.users.categories.edit', $category) }}" class="btn btn-sm btn-warning">
                                    <i  class="ti ti-pencil"></i>
                                </a>

                                <form action="{{ route('dashboard.users.categories.destroy', $category) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i  class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucune catégorie pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
