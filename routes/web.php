<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;

Route::get("/", [GuestController::class, "create"])->name("guest.form");
Route::post("/submit", [GuestController::class, "store"])->name("guest.store");
