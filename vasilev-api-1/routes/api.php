<?php
use App\Http\Controllers\AdvertisignsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatsController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\ResponsesController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;


Route::controller(AuthController::class)
    ->prefix('/auth')
    ->group(function () {
        Route::post('/login', 'login');
        Route::post('/signup', 'signup');
        Route::get('/getMe', 'getMe');
    });


Route::controller(UsersController::class)
    ->prefix('/users')
    ->group(function () {
        Route::get('/{id}', 'show');
    });

Route::controller(TagsController::class)
    ->prefix('/tags')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store')->middleware('roles:ADMIN');
        Route::patch('/{id}', 'update')->middleware('roles:ADMIN');
        Route::delete('/{id}', 'delete')->middleware('roles:ADMIN');
    });
Route::controller(AdvertisignsController::class)
    ->prefix('/advertisigns')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/getMyAds', 'getUserAds')->middleware('auth:sanctum');
        Route::get('/{id}', 'show');
        Route::post('/', 'store');
        Route::patch('/{id}', 'update');
        Route::delete('/{id}', 'delete');

    });
Route::controller(ResponsesController::class)
    ->prefix('/responses')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/my', 'getMyResponces');
        // Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::get('/advertising/{id}/responces');
    });
Route::controller(ChatsController::class)
    ->prefix('/chats')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::get('/responce/{responceId}/messages', 'getMessages');
        Route::post('/', 'store');
    });
Route::controller(ImagesController::class)
    ->prefix('/images')
    ->group(function () {
        Route::post('/add', 'store');
    });
