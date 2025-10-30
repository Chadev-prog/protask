<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\TaskController;

// Page d’accueil (redirige selon le rôle si connecté)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes Dashboard (protégées par auth)
Route::middleware(['auth'])->group(function () {

    // Admin
    Route::get('/dashboard/admin', function () {
        return view('dashboard.admin.index');
    })->name('dashboard.admin');

    // User
    Route::get('/dashboard/users', function () {
        return view('dashboard.users.index');
    })->name('dashboard.users');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Dashboard générique -> redirige selon rôle
Route::get('/dashboard', [HomeController::class, 'redirectDashboard'])
    ->middleware('auth')
    ->name('dashboard');



// Page d’inscription (accessible uniquement si non connecté)
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
                ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    // Page de connexion (accessible uniquement si non connecté)
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/admin/users', [UserController::class, 'index'])->name('dashboard.admin.users.index');
    Route::delete('/dashboard/admin/users/{id}', [UserController::class, 'destroy'])->name('dashboard.admin.users.destroy');
});



// ...
Route::middleware(['auth'])->prefix('dashboard/users')->name('dashboard.users.')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
});


Route::middleware(['auth'])
    ->prefix('dashboard/users')
    ->name('dashboard.users.')
    ->group(function () {
        Route::resource('tasks', TaskController::class)->except(['show']);
    });







use App\Http\Controllers\Admin\AdminTaskController;

// Toutes les routes protégées par auth
Route::middleware(['auth'])->prefix('dashboard/admin')->name('dashboard.admin.')->group(function () {

    // Liste des tâches
    Route::get('tasks', [AdminTaskController::class, 'index'])->name('tasks.index');

    // Détail d'une tâche
    Route::get('tasks/{task}', [AdminTaskController::class, 'show'])->name('tasks.show');

    // Formulaire d'édition
    Route::get('tasks/{task}/edit', [AdminTaskController::class, 'edit'])->name('tasks.edit');

    // Mise à jour d'une tâche
    Route::put('tasks/{task}', [AdminTaskController::class, 'update'])->name('tasks.update');

    // Suppression d'une tâche
    Route::delete('tasks/{task}', [AdminTaskController::class, 'destroy'])->name('tasks.destroy');
});









use App\Http\Controllers\Admin\AdminCategoryController;

Route::prefix('dashboard/admin')
    ->name('dashboard.admin.')
    ->middleware(['auth']) // uniquement auth
    ->group(function () {
        Route::resource('categories', AdminCategoryController::class);
    });








// Déconnexion
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
            ->middleware('auth')
            ->name('logout');


// Auth routes générées par Breeze
require __DIR__.'/auth.php';
