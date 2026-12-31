<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Api\AuthController;

Route::group(['prefix' => 'v1'], function () {  //api/v1/departments

 
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function() {
        //Authentication
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/departments', [DepartmentController::class, 'index']); //api/v1/departments
        Route::post('/departments', [DepartmentController::class, 'storeDepartment']); //api/v1/departments
        Route::get('/departments/{id}', [DepartmentController::class, 'showDepartment']); //api/v1/departments/{id}
        Route::put('/departments/{id}', [DepartmentController::class, 'updateDepartment']); //api/v1/departments/{id}
        Route::delete('/departments/{id}', [DepartmentController::class, 'deleteDepartment']); //api/v1/departments/{id}

        Route::apiResource('employees', EmployeeController::class); 

    
    });



});


