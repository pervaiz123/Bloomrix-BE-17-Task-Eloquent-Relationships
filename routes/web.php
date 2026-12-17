<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeProjectController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/employees');

Route::resource('departments', DepartmentController::class);

Route::resource('designations', DesignationController::class);

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

Route::get('/employees/trashed', [
    EmployeeController::class,
    'trashed',
])->name('employees.trashed');

Route::put('/employees/{id}/restore', [
    EmployeeController::class,
    'restore',
])->whereNumber('id')->name('employees.restore');

Route::resource('employees', EmployeeController::class);

Route::post('/employees/{employee}/projects', [
    EmployeeProjectController::class,
    'store',
])->name('employees.projects.store');

Route::delete('/employees/{employee}/projects/{project}', [
    EmployeeProjectController::class,
    'destroy',
])->name('employees.projects.destroy');
