<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PlainCrudController;
use App\Http\Controllers\CrudTransactionController;
use App\Http\Controllers\CrudImageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('admin/login', [AdminController::class, 'login']);
Route::post('teacher/login', [TeacherController::class, 'login']);
Route::post('student/login', [StudentController::class, 'login']);

Route::middleware('role:admin')->group(function () {
    Route::post('/with-images', [CrudImageController::class, 'store']);
    Route::patch('/with-images/{crudImage}', [CrudImageController::class, 'update']);
    Route::delete('/with-images/{crudImage}', [CrudImageController::class, 'destroy']);

    Route::post('/transactions', [CrudTransactionController::class, 'store']);
    Route::patch('/transactions/{crudTransaction}', [CrudTransactionController::class, 'update']);
    Route::delete('/transactions/{crudTransaction}', [CrudTransactionController::class, 'destroy']);

    Route::apiResource('admins', AdminController::class);
    Route::apiResource('teachers', TeacherController::class);
    Route::apiResource('students', StudentController::class);
});

Route::middleware('role:admin,teacher')->group(function () {
    Route::get('/with-images', [CrudImageController::class, 'index']);
    Route::get('/with-images/{crudImage}', [CrudImageController::class, 'show']);

    Route::get('/transactions', [CrudTransactionController::class, 'index']);
    Route::get('/transactions/{crudTransaction}', [CrudTransactionController::class, 'show']);

    Route::post('/plain', [PlainCrudController::class, 'store']);
    Route::patch('/plain/{plainCrud}', [PlainCrudController::class, 'update']);
    Route::delete('/plain/{plainCrud}', [PlainCrudController::class, 'destroy']);
});

Route::middleware('role:admin,teacher,student')->group(function () {
    Route::get('/plain', [PlainCrudController::class, 'index']);
    Route::get('/plain/{plainCrud}', [PlainCrudController::class, 'show']);
});