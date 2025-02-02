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
});

Auth::routes();

// Route User
Route::middleware(['auth', 'user-role:user'])->group(function () {
    Route::get("/home", [HomeController::class, 'userHome'])->name("user");
});
// Route Editor
Route::middleware(['auth', 'user-role:editor'])->group(function () {
    Route::get("/editor/home", [HomeController::class, 'editorHome'])->name("editor");
});
// Route Admin
Route::middleware(['auth', 'user-role:admin'])->group(function () {
    Route::get("/admin/home", [PengajuanController::class, 'index'])->name("admin");
});

Route::get('/pengjuan/{pengajuan_id}', [PengajuanController::class, 'getById']);
Route::get('/formpengajuan', [PengajuanController::class, 'form'])->name('pengajuan.form');
Route::get('/formpengajuanadmin', [PengajuanController::class, 'formAdmin'])->name('pengajuan.form');
Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
Route::post('/pengajuan/store', [PengajuanController::class, 'store'])->name('pengajuan.store');
Route::post('/pengajuanadmin/store', [PengajuanController::class, 'storeAdmin'])->name('pengajuanadmin.store');
