<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class AdminTaskController extends Controller
{
    /**
     * Applique le middleware auth à toutes les méthodes
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affiche la liste des tâches avec l'utilisateur associé
     */
    public function index()
    {
        // Vérification du rôle admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès refusé : réservé aux administrateurs.');
        }

        // Récupérer les tâches avec la relation user (id et name seulement)
        $tasks = Task::with('user:id,name')
                     ->get(['id', 'title', 'description', 'user_id', 'created_at']);

        return view('dashboard.admin.tasks.index', compact('tasks'));
    }

    /**
     * Affiche le détail d’une tâche
     */
    public function show($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $task = Task::with('user:id,name')->findOrFail($id);

        return view('dashboard.admin.tasks.show', compact('task'));
    }

    /**
     * Affiche le formulaire de modification d’une tâche
     */
    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $task = Task::findOrFail($id);

        return view('dashboard.admin.tasks.edit', compact('task'));
    }

    /**
     * Met à jour une tâche
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $task = Task::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $task->update($request->only('title', 'description'));

        return redirect()->route('dashboard.admin.tasks.index')
                         ->with('success', 'Tâche mise à jour avec succès.');
    }

    /**
     * Supprime une tâche
     */
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('dashboard.admin.tasks.index')
                         ->with('success', 'Tâche supprimée avec succès.');
    }
}


