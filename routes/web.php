<?php
use App\Http\Controllers\SemenceController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
|
| Routes publiques (accessibles sans connexion)
|
*/

// Page d'accueil - redirection vers le login
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Routes d'authentification
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Routes protégées (nécessitent une connexion)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des semences
    Route::resource('semences', SemenceController::class)->names([
        'index' => 'semences.index',
        'create' => 'semences.create',
        'store' => 'semences.store',
        'show' => 'semences.show',
        'edit' => 'semences.edit',
        'update' => 'semences.update',
        'destroy' => 'semences.destroy'
    ]);
});

/*
|--------------------------------------------------------------------------
| Routes d'authentification Laravel (optionnel)
|--------------------------------------------------------------------------
*/

// Auth::routes();
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
