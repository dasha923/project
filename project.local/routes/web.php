<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExerciseController;

Route::get('/', [ExerciseController::class, 'index']);
Route::get('/exercises/{id}', [ExerciseController::class, 'show'])->name('exercises.show');
Route::post('/exercises/{id}/check', [ExerciseController::class, 'checkAnswer'])->name('exercises.check');
Route::get('/exercises/{id}/clue', [ExerciseController::class, 'getClue'])->name('exercises.clue');
Route::get('/exercises/{id}/next', [ExerciseController::class, 'getNextExercise']);