<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Get all employees
Route::get('/employees', [EmployeeController::class, 'index']);

// Add a new employee
Route::post('/employees', [EmployeeController::class, 'store']);

// Get departments for the combo box
Route::get('/departments', [EmployeeController::class, 'getDepartments']);

// Edit employee by id
Route::put('/employees/edit/{id}',[EmployeeController::class,'editEmployeeById']); 

// Delete employee by id
Route::delete('/employees/delete/{id}', [EmployeeController::class,'deleteEmployeeById']);

//Search employee
Route::get('/employees/search', [EmployeeController::class,'search']);

//Get departmentById
Route::get('/departments/{id}', [EmployeeController::class,'departmentById']);

//Get employeeById
Route::get('/employees/{id}', [EmployeeController::class,'employeeById']);
