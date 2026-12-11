<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\TurmaController;
use App\Models\Aluno;
use App\Models\Professor;
use App\Models\Turma;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Página inicial
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $totalProfessores = Professor::count();
    $totalTurmas = Turma::count();
    $totalAlunos = Aluno::count();

    return view('dashboard', compact(
        'totalProfessores',
        'totalTurmas',
        'totalAlunos'
    ));

})->middleware(['auth', 'verified', 'admin'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Gestão do Sistema
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Professores
    |--------------------------------------------------------------------------
    */

    Route::resource('professores', ProfessorController::class)
        ->parameters([
            'professores' => 'professor'
        ]);


    /*
    |--------------------------------------------------------------------------
    | Turmas
    |--------------------------------------------------------------------------
    */

    Route::resource('turmas', TurmaController::class);


    /*
    |--------------------------------------------------------------------------
    | Alunos
    |--------------------------------------------------------------------------
    */

    Route::resource('alunos', AlunoController::class);

});


/*
|--------------------------------------------------------------------------
| Perfil do utilizador
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';