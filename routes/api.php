<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('registre',[UserController::class,'registre']);
Route::post('login',[UserController::class,'login']);
Route::post('logout',[UserController::class,'logout'])->middleware('auth:sanctum');


Route::get('user/{id}/profile',[UserController::class,'showProfile']);
Route::get('user/{id}/tasks',[UserController::class,'showTasks']);

Route::apiResource('task', TaskController::class);
Route::get('task/{id}/user',[TaskController::class,'showUser']);

Route::apiResource('profile',ProfileController::class);

Route::post('/tasks/{task_id}/categories',[TaskController::class,'addCategoriesToTask']);
Route::get('/tasks/{task_id}/categories',[TaskController::class,'getTaskCategories']);


Route::apiResource('category',CategoryController::class);