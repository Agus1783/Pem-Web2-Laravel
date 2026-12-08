<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CobaController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome"); // view(folder) 'welcome'(file)
});

Route::get("/coba", function () {
    return view("coba");
});


Route::get("/about", [BlogController::class, "about"])->middleware("guest");
Route::get("/login", [LoginController::class, "index"])
    ->middleware("guest")
    ->name("login");
Route::post("/login", [LoginController::class, "login"])->middleware("guest");

// Logout
Route::post("/logout", [LoginController::class, "logout"])->middleware("auth");

// Halaman yang harus login
Route::middleware("auth")->group(function () {
    Route::get("/dashboard", [AdminController::class, "dashboard"])->name("dashboard");
    Route::get("/page1", [AdminController::class, "page1"])->name("page1");
    Route::get("/page2", [AdminController::class, "page2"])->name("page2");

    // CRUD menu navigasi (tabel tbmenu) — Praktikum 7
    Route::get('/menunav', [AdminController::class, 'menunav']);
    Route::get('/menunav/tambah', [AdminController::class, 'menunav_tambah']);
    Route::post('/menunav/tambah_simpan', [AdminController::class, 'menunav_tambah_simpan']);
    Route::get('/menunav/edit', [AdminController::class, 'menunav_edit']);
    Route::post('/menunav/edit_simpan', [AdminController::class, 'menunav_edit_simpan']);
    Route::get('/menunav/hapus', [AdminController::class, 'menunav_hapus']);

    //Prak 8
    Route::get('/laporan', [CobaController::class, 'laporan']);
    Route::get("/home", [BlogController::class, "index"]);

    Route::get("/post", function () {
        return view("pages.post");
    });
});
