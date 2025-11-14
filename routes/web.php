<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

// --- Rutas para ESTUDIANTES ---
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/validate-dni', [LoginController::class, 'validateDNI'])->name('validar.dni');
Route::get('/dashboard', [LoginController::class, 'showDashboard'])->name('dashboard');
Route::get('/espera', [LoginController::class, 'showWaitPage'])->name('espera');
Route::get('/votar', [LoginController::class, 'showVotingPage'])->name('votar');
Route::post('/votar', [LoginController::class, 'submitVote'])->name('votar.submit');


// --- Rutas para PROFESORES (Administradores) ---
Route::prefix('professor')->group(function () {
    Route::get('/login', [LoginController::class, 'showProfessorLoginForm'])->name('professor.login');
    Route::post('/validate', [LoginController::class, 'validateProfessorLogin'])->name('professor.validate');
    Route::get('/dashboard', [LoginController::class, 'showProfessorDashboard'])->name('professor.dashboard');
    Route::get('/espera', [LoginController::class, 'showProfessorWaitPage'])->name('professor.espera');
    Route::get('/logout', [LoginController::class, 'professorLogout'])->name('professor.logout');
});

Route::get('/resultados', [LoginController::class, 'showResultsPage'])->name('resultados');
Route::get('/resultados/exportar/todo', [LoginController::class, 'generarPDFResultados'])->name('resultados.exportar.todo');
