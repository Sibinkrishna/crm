<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UsersController as AdminUserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/test',[PageController::class, 'home'])->name('web.home');
Route::get('/',[PageController::class, 'dash'])->name('web.dash');
Route::get('admin-login',[AdminAuthController::class, 'adminLoginIndex'])->name('admin.login')->middleware('guest:admin');
Route::post('admin-login',[AdminAuthController::class, 'login'])->name('admin.login-post');
Route::group(['middleware' => ['auth:admin'],'as' => 'admin.'], function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/admins', [AdminAuthController::class, 'index'])->name('index')->middleware('permission:user.view');
    Route::get('/admins/data', [AdminAuthController::class, 'data'])->name('data')->middleware('permission:user.view');
    Route::get('/admins/create', [AdminAuthController::class, 'create'])->name('create')->middleware('permission:user.create');
    Route::post('/admins/store', [AdminAuthController::class, 'adminAuthStore'])->name('store')->middleware('permission:user.create');

    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:role.view');
    Route::get('roles/data', [RoleController::class, 'roleViewdata'])->name('roles.roleViewdata')->middleware('permission:role.view');

    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:role.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:role.create');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:role.edit');
    Route::get('roles/{role}/edit-modal', [RoleController::class, 'editModal'])->name('roles.edit.modal')->middleware('permission:role.edit');
    Route::post('roles/{role}/update', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:role.edit');
    Route::delete('roles/{role}/delete', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:role.delete');
    // Route::delete('roles/{id}/delete', [RoleController::class, 'destroy'])->name('role.delete')->middleware('permission:role.delete');

    Route::post('roles/{role}/permissions', [RoleController::class, 'syncPermissions'])->name('roles.permissions.sync')->middleware('permission:role.edit');

    Route::resource('permissions', PermissionController::class)->middleware('permission:permission.view');

});


// Route::prefix('admin')->name('admin.')->group(function () {

//     });
