<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ModuleController;

Route::get('/', [HomeController::class, 'index'])->name('home');


// // Ikasleen zerrenda
// Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// // Ikasle bati alta emateko
// Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
// Route::post('/students', [StudentController::class, 'store'])->name('students.store');

// // Ikasle baten fitxa ikusteko
// Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

// // Ikasle bat aldatzeko
// Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
// Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');

// // Ikasle bat ezabatzeko
Route::get('/students/{student}/delete', [StudentController::class, 'delete'])->name('students.delete');
// Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

Route::resource('students', StudentController::class);

Route::get('/teachers/{teacher}/delete', [TeacherController::class, 'delete'])->name('teachers.delete');

Route::resource('teachers', TeacherController::class);

Route::get('/modules/{module}/delete', [ModuleController::class, 'delete'])->name('modules.delete');

Route::resource('modules', ModuleController::class);


