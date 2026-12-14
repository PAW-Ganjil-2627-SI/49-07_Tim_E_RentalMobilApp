<?php
    use App\Http\Controllers\Api\KendaraanController;
    use Illuminate\Support\Facades\Route;
    Route::name('api.')->group(function () {
    Route::apiResource('kendaraan', KendaraanController::class);
});