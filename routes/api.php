<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Multitenancy\Http\Middleware\NeedsTenant;
use App\Http\Controllers\Authentication\LoginController;
use App\Http\Controllers\Authentication\TenantController;
use App\Http\Controllers\Authentication\RegisterController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', RegisterController::class)
    ->withoutMiddleware([NeedsTenant::class]);

Route::post('/login', LoginController::class)
    ->withoutMiddleware([NeedsTenant::class]);

Route::get('/list-tenants', [TenantController::class, 'listTenants'])
    ->middleware('auth:sanctum')->withoutMiddleware([NeedsTenant::class]);

