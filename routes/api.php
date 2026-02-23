<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\User\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::prefix('admin')
->controller(AdminController::class)
->group(function() {
    Route::post('assign-roles', 'assignRoles');
    Route::post('assign-permissions', 'assignPermissions');
});

Route::prefix('roles')
->controller(RoleController::class)
// ->middleware(['auth:sanctum', 'set.organization'])
->group(function() {
    Route::get('/', 'index');
    Route::post('/', 'Store');
    Route::get('{role}', 'show');
    Route::put('{role}', 'update');
    Route::delete('roles/{role}', 'destroy');
});

Route::prefix('users')
->controller(UserController::class)
->middleware(['auth:sanctum', 'set.organization'])
->group(function() {
    Route::get('/', 'index')->middleware(['permission:viewAny_user']);
    Route::post('/', 'Store')->middleware(['permission:create_user']);
    Route::get('{user}', 'show');
    Route::get('{user}/get-all-roles', 'getAllRoles');
    Route::put('{user}', 'update');
    Route::delete('{user}', 'destroy')->middleware(['permission:deleteAny_user']);
});