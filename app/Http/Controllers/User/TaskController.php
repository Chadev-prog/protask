<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TaskStatusNotification;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->get(); // Récupère seulement les tâches de l'utilisateur

        return view('dashboard.users.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();

        return view('dashboard.users.tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date'    => ['nullable', 'date'],
            'priority'    => ['required', 'in:low,medium,high'],
            'status'      => ['required', 'in:todo,in_progress,done'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $task = Task::create([
            'user_id'     => Auth::id(),
            'category_id' => $validated['category_id'] ?? null,
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date'    => $validated['due_date'] ?? null,
            'priority'    => $validated['priority'],
            'status'      => $validated['status'],
        ]);

        $this->sendNotification($task);

        return redirect()->route('dashboard.users.tasks.index')
            ->with('success', 'Tâche créée avec succès.');
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);

        $categories = Category::where('user_id', Auth::id())->get();

        return view('dashboard.users.tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date'    => ['nullable', 'date'],
            'priority'    => ['required', 'in:low,medium,high'],
            'status'      => ['required', 'in:todo,in_progress,done'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $task->update($validated);

        $this->sendNotification($task);

        return redirect()->route('dashboard.users.tasks.index')
            ->with('success', 'Tâche mise à jour.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        $task->delete();

        return redirect()->route('dashboard.users.tasks.index')
            ->with('success', 'Tâche supprimée.');
    }

    private function authorizeTask(Task $task): void
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }
    }

    private function sendNotification(Task $task)
{
    $user = Auth::user();

    // Construire le message et le type
    if ($task->status === 'done' && !$task->notified_terminated) {
        $user->notify(new TaskStatusNotification($task));

        // Broadcast temps réel
        broadcast(new \App\Events\TaskNotificationEvent($user, [
            'message' => "Bravo 🎉 ! Vous avez terminé la tâche : {$task->title}",
            'type'    => 'success'
        ]));

        $task->update(['notified_terminated' => true]);
    }

    if ($task->status !== 'done' && $task->due_date && $task->due_date < now() && !$task->notified_late) {
        $user->notify(new TaskStatusNotification($task));

        // Broadcast temps réel
        broadcast(new \App\Events\TaskNotificationEvent($user, [
            'message' => "⚠️ La tâche '{$task->title}' est en retard",
            'type'    => 'warning'
        ]));

        $task->update(['notified_late' => true]);
    }
}

}
