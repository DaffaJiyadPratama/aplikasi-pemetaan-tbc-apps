<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PetaController;

Route::get("/", [PetaController::class, "index"])->middleware('logout.public');

Route::post("/hitung-kde", [PetaController::class, 'hitungKDE'])->name('hitung.kde');

Route::post('/export-kde-excel', [PetaController::class, 'exportKDEExcel'])->name('export.kde.excel');

Route::get("/login", [LoginController::class, "index"])
    ->middleware(['logout.public', 'allow.login.ip'])
    ->name('login');

Route::post("/login-proses", [LoginController::class, "login_proses"])
    ->middleware('allow.login.ip')
    ->name('login-proses');

Route::get("/register", [LoginController::class, "register"])
    ->middleware(['logout.public', 'allow.login.ip'])
    ->name('register');

Route::post("/register-proses", [LoginController::class, "register_proses"])
    ->middleware('allow.login.ip')
    ->name('register-proses');

Route::get("/reset-password", [LoginController::class, "reset_password"])
    ->middleware(['logout.public', 'allow.login.ip'])
    ->name('reset-password');

Route::post("/reset-password-proses", [LoginController::class, "reset_password_proses"])
    ->middleware('allow.login.ip')
    ->name('reset-password-proses');

Route::get("/validasi-reset-password", [LoginController::class, "validasi_reset_password"])
    ->middleware(['logout.public', 'allow.login.ip'])
    ->name('validasi-reset-password');

Route::post("/validasi-reset-password-proses", [LoginController::class, "validasi_reset_password_proses"])
    ->middleware('allow.login.ip')
    ->name('validasi-reset-password-proses');

// ROUTE TERPROTEKSI UNTUK ADMIN/STAFF SAJA
Route::group(['prefix' => 'admin', 'middleware' => ['auth'], 'as' => 'admin.'], function () {

    Route::get("/pemetaan", [HomeController::class, "pemetaan"])->name('pemetaan');

    Route::get("/datatb", [PetaController::class, "datatb"])->name('datatb');
    Route::get("/createtb", [PetaController::class, "createtb"])->name('TbcData.createtb');
    Route::post("/storetb", [PetaController::class, "storetb"])->name('TbcData.storetb');

    Route::get("/metode", [PetaController::class, "metode"])->name('metode');

    Route::get("/edittb/{No}", [PetaController::class, "edittb"])->name('TbcData.edittb');
    Route::put("/updatetb/{No}", [PetaController::class, "updatetb"])->name('TbcData.updatetb');
    Route::delete("/deletetb/{No}", [PetaController::class, "deletetb"])->name('TbcData.deletetb');

    Route::get("/user", [HomeController::class, "index"])->name('index');
    Route::get("/create", [HomeController::class, "create"])->name('user.create');
    Route::post("/store", [HomeController::class, "store"])->name('user.store');

    Route::get("/edit/{id}", [HomeController::class, "edit"])->name('user.edit');
    Route::put("/update/{id}", [HomeController::class, "update"])->name('user.update');
    Route::delete("/delete/{id}", [HomeController::class, "delete"])->name('user.delete');

    Route::post("/logout", [LoginController::class, "logout"])->name('logout');
});
