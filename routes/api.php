
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Api\AuthController;

Route::group(['prefix' => 'v1'], function () {

    // Public APIs
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Authenticated APIs
    Route::middleware('auth:sanctum')->group(function () {

        // Authentication
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Department APIs - Admin only
        Route::middleware('role:Admin')->group(function () {

            Route::get('/departments', [DepartmentController::class, 'index']);
            Route::post('/departments', [DepartmentController::class, 'storeDepartment']);
            Route::get('/departments/{id}', [DepartmentController::class, 'showDepartment']);
            Route::put('/departments/{id}', [DepartmentController::class, 'updateDepartment']);
            Route::delete('/departments/{id}', [DepartmentController::class, 'deleteDepartment']);

        });

        // Employee APIs - Admin and HR can create/update
        Route::middleware('role:Admin,HR')->group(function () {

            Route::post('/employees', [EmployeeController::class, 'store']);
            Route::put('/employees/{employee}', [EmployeeController::class, 'update']);
            Route::patch('/employees/{employee}', [EmployeeController::class, 'update']);

        });

        // Employee APIs - Admin only can delete
        Route::middleware('role:Admin')->group(function () {

            Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

        });

        // All authenticated users can view employees (temporary policy)
        Route::get('/employees', [EmployeeController::class, 'index']);
        Route::get('/employees/{employee}', [EmployeeController::class, 'show']);

    });

});
