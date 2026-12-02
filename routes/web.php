<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\LoginController;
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
    Route::get("/dashboard", function () {
        return view("dashboard");
    })->name("dashboard");

    Route::get("/home", [BlogController::class, "index"]);

    Route::get("/post", function () {
        return view("pages.post");
    });
});
