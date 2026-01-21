<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\EmployeeController; 

Route::get('/', function () {
    return view('welcome');
});
//Show the Form
Route::get('/add-employee', function () {
    return Inertia::render('Employee/Create');
});

//save the employee
Route::post('/employees', [EmployeeController::class, 'store']);

Route::get('/search-employee', function () {
    return Inertia::render('Employee/SearchPage');
});

Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit']); 
