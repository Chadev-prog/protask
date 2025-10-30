<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // Liste des catégories de l'utilisateur connecté
    public function index()
    {
        $categories = Category::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('dashboard.users.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('dashboard.users.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'color'       => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'description' => ['nullable', 'string'],
            'is_public'   => ['nullable', 'boolean'],
        ]);

        Category::create([
            'user_id'     => Auth::id(),
            'name'        => $validated['name'],
            'color'       => $validated['color'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_public'   => (bool) ($validated['is_public'] ?? false),
        ]);

        return redirect()
            ->route('dashboard.users.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(Category $category)
    {
        $this->authorizeCategory($category);

        return view('dashboard.users.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($category);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'color'       => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'description' => ['nullable', 'string'],
            'is_public'   => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name'        => $validated['name'],
            'color'       => $validated['color'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_public'   => (bool) ($validated['is_public'] ?? false),
        ]);

        return redirect()
            ->route('dashboard.users.categories.index')
            ->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);

        $category->delete();

        return redirect()
            ->route('dashboard.users.categories.index')
            ->with('success', 'Catégorie supprimée.');
    }

    private function authorizeCategory(Category $category): void
    {
        if ($category->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
    }
}
