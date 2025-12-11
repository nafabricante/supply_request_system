<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SupplyItemController;
use App\Http\Controllers\SupplyRequestController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name ('login');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Supply Items Routes (Admin only)
Route::get('/admin/items', [SupplyItemController::class, 'index']);
Route::get('/admin/items/add', [SupplyItemController::class, 'add']);
Route::post('/admin/items/create', [SupplyItemController::class, 'create']);
Route::get('/admin/items/edit/{id}', [SupplyItemController::class, 'edit']);
Route::post('/admin/items/update/{id}', [SupplyItemController::class, 'update']);
Route::post('/admin/items/delete/{id}', [SupplyItemController::class, 'delete']);

// Supply Request Routes
Route::get('/requests', [SupplyRequestController::class, 'index']);
Route::get('/requests/create', [SupplyRequestController::class, 'create']);
Route::post('/requests/store', [SupplyRequestController::class, 'store']);
Route::get('/requests/view/{id}', [SupplyRequestController::class, 'view']);
Route::post('/requests/approve/{id}', [SupplyRequestController::class, 'approve']);
Route::post('/requests/decline/{id}', [SupplyRequestController::class, 'decline']);
Route::post('/requests/fulfill/{id}', [SupplyRequestController::class, 'fulfill']);
Route::post('/requests/cancel/{id}', [SupplyRequestController::class, 'cancel']);
Route::post('/requests/delete/{id}', [SupplyRequestController::class, 'delete']);

// users (admin only)
Route::get('/admin/users', [AuthController::class, 'manageUsers']);
Route::get('/admin/users/add', [AuthController::class, 'addUser']);
Route::post('/admin/users/create', [AuthController::class, 'createUser']);
Route::get('/admin/users/edit/{id}', [AuthController::class, 'editUser']);
Route::post('/admin/users/update/{id}', [AuthController::class, 'updateUser']);
Route::post('/admin/users/delete/{id}', [AuthController::class, 'deleteUser']);
