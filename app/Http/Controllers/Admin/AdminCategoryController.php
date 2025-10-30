<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCategoryController extends Controller
{
    /**
     * Liste des catégories
     */
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('dashboard.admin.categories.index', compact('categories'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('dashboard.admin.categories.create');
    }

    /**
     * Enregistrement d'une nouvelle catégorie
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'is_public'   => 'boolean',
        ]);

        Category::create([
            'user_id'     => Auth::id(), // admin qui crée
            'name'        => $request->name,
            'color'       => $request->color,
            'description' => $request->description,
            'is_public'   => $request->boolean('is_public'),
        ]);

        return redirect()->route('dashboard.admin.categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Formulaire de modification
     */
    public function edit(Category $category)
    {
        return view('dashboard.admin.categories.edit', compact('category'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
            'color'       => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'is_public'   => 'boolean',
        ]);

        $category->update([
            'name'        => $request->name,
            'color'       => $request->color,
            'description' => $request->description,
            'is_public'   => $request->boolean('is_public'),
        ]);

        return redirect()->route('dashboard.admin.categories.index')->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Suppression
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('dashboard.admin.categories.index')->with('success', 'Catégorie supprimée avec succès.');
    }
}
