@extends('dashboard.layouts.users')
@section('content')
<div class="container-fluid" style="margin-top:10px; max-width: 720px;">
    <h2 class="mb-4">Modifier la catégorie</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('dashboard.users.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Couleur</label>
                    <div class="input-group">
                        <input type="text" name="color" value="{{ old('color', $category->color) }}"
                               class="form-control @error('color') is-invalid @enderror" placeholder="#4A90E2">
                        <input type="color" class="form-control form-control-color ms-2"
                               onchange="this.previousElementSibling.value=this.value"
                               value="{{ old('color', $category->color ?? '#4A90E2') }}">
                        @error('color')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Optionnel…">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_public" name="is_public" value="1"
                           {{ old('is_public', $category->is_public) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_public">Catégorie publique</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('dashboard.users.categories.index') }}" class="btn btn-light">Retour</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
