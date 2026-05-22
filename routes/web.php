<?php

use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth/login');
})->middleware('guest');

Auth::routes();

// Explicit logout route (accessible post-auth)
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Route User
Route::middleware(['auth', 'user-role:0'])->group(function () {
    Route::get("/home", [HomeController::class, 'userHome'])->name("user");
    Route::get('/formpengajuan', [PengajuanController::class, 'form'])->name('pengajuan.form');
    Route::post('/pengajuan/store', [PengajuanController::class, 'store'])->name('pengajuan.store');
});
// Route Editor
Route::middleware(['auth', 'user-role:1'])->group(function () {
    Route::get("/editor/home", [HomeController::class, 'editorHome'])->name("editor");
});
// Route Admin
Route::middleware(['auth', 'user-role:2'])->group(function () {
    Route::get("/admin/home", [PengajuanController::class, 'index'])->name("admin");
    Route::get('/formpengajuanadmin', [PengajuanController::class, 'formAdmin'])->name('pengajuan.admin.form');
    Route::post('/pengajuanadmin/store', [PengajuanController::class, 'storeAdmin'])->name('pengajuanadmin.store');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'getById'])->name('pengajuan.detail');
    Route::patch('/pengajuan/{id}/approve', [PengajuanController::class, 'approve'])->name('pengajuan.approve');
    Route::patch('/pengajuan/{id}/reject', [PengajuanController::class, 'reject'])->name('pengajuan.reject');
    Route::delete('/pengajuan/{id}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
});
