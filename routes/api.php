<?php
use App\Http\Controllers\CamionerosController;
use App\Http\Controllers\CamionController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post("/register",[AuthController::class,"register"]);
Route::post("/login",[AuthController::class,"login"]);
Route::middleware('auth:sanctum')->group(function(){
 Route::prefix("camioneros")->group(function() {
    Route::get("/", [CamionerosController::class, "index"] );
    Route::post("/", [CamionerosController::class, "store"] );
    Route::put("/{camioneros}", [CamionerosController::class, "update"] );
    Route::get("/{camioneros}", [CamionerosController::class, "show"] );
    Route::get("/{camioneros}/paquetes", [CamionerosController::class, "listarPaquetes"] );
    Route::get("/paquetes/{id}", [CamionerosController::class, "verDetallePaquete"] );
});
 });
Route::get('/user', function (Request $request) {
    return $request->user();
       
})->middleware('auth:sanctum');
Route::prefix("camiones")->group(function() {
    Route::get("/", [CamionController::class, "index"] );
    Route::post("/", [CamionController::class, "store"] );
    Route::get("/{camion}", [CamionController::class, "show"] );
    Route::put("/{camion}", [CamionController::class, "update"] );
    
});
