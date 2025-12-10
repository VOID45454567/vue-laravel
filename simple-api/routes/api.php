<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuItemsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\TablesController;
use App\Http\Controllers\UserController;


Route::controller(AuthController::class)
    ->prefix('/auth')
    ->group(function () {
        Route::post('/singup', 'singup')
            ->middleware(['auth:sanctum', 'role:admin']);
        Route::post('/login', 'login');
        Route::post('/logout', 'logout')
            ->middleware(['auth:sanctum']);
    });

Route::controller(RolesController::class)
    ->prefix('/roles')
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/', 'index')->middleware('role:admin');
    });

Route::controller(UserController::class)
    ->prefix('/users')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/', 'index')->middleware('role:admin');
    });

Route::controller(ShiftController::class)
    ->prefix('/shifts')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function () {
        Route::post('/', 'store');
        Route::post('/{id}/open', 'open');
        Route::post('/{id}/close', 'close');
        Route::post('/{id}/user', 'addWorkerToShift');
        Route::get('/{id}/orders', 'getShiftOrders');
    });
Route::controller(TablesController::class)
    ->prefix('/tables')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::post('/', 'store');
    });

Route::controller(OrderController::class)
    ->prefix('/orders')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::post('/', 'store')->middleware('role:waiter');
        Route::get('/{id}', 'show')->middleware('role:waiter');
        Route::get('/{id}/accepted', 'getAccepted')->middleware('role:waiter');
        Route::patch('/{id}/change-status', 'changeStatus')->middleware('role:waiter|baker');
        Route::post('/{id}/add-items', 'addItems')->middleware('role:waiter');
    });

Route::controller(OrderController::class)
    ->prefix('/orders')
    ->middleware(['auth:sanctum', 'role:baker'])
    ->group(function () {
        Route::get('/current-shift/taken', 'getTaken');
    });
Route::controller(MenuItemsController::class)
    ->prefix('/menu')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function () {
        Route::post('/', 'store');
    });