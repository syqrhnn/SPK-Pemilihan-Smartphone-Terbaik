<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SmartphoneController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\SawController;
use Illuminate\Support\Facades\Route;

// Redirect root ke login
Route::get("/", fn() => redirect()->route("login"));

// Authenticated routes
Route::middleware(["auth", "verified"])->group(function () {
    // Dashboard
    Route::get("/dashboard", [DashboardController::class, "index"])->name(
        "dashboard",
    );

    // CRUD Smartphone
    Route::resource("smartphone", SmartphoneController::class);

    // CRUD Kriteria
    Route::resource("kriteria", KriteriaController::class)->parameters([
        "kriteria" => "kriteria",
    ]);

    // Perhitungan SAW
    Route::get("/saw", [SawController::class, "index"])->name("saw.index");
    Route::post("/saw/score", [SawController::class, "storeScore"])->name(
        "saw.score",
    );
    Route::post("/saw/calculate", [SawController::class, "calculate"])->name(
        "saw.calculate",
    );
    Route::post("/saw/reset", [SawController::class, "reset"])->name(
        "saw.reset",
    );
    Route::get("/saw/results", [SawController::class, "results"])->name(
        "saw.results",
    );

    // Ranking (alias ke saw.results)
    Route::get("/ranking", [SawController::class, "results"])->name(
        "ranking.index",
    );
});

require __DIR__ . "/auth.php";
