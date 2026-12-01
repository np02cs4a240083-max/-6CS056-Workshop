
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Display all students
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

// Show registration form
Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

// Store student
Route::post('/students', [StudentController::class, 'store'])
    ->name('students.store');

// Edit student
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])
    ->name('students.edit');

// Update student
Route::put('/students/{id}', [StudentController::class, 'update'])
    ->name('students.update');

// Delete student
Route::delete('/students/{id}', [StudentController::class, 'destroy'])
    ->name('students.destroy');
