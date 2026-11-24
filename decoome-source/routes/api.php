<?php

use App\Http\Controllers\api\FallbackController;
use Illuminate\Support\Facades\Route;

if (file_exists(base_path('routes/custom/api.php'))) {
    require 'custom/api.php';
}

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
*/

// FallBack
Route::fallback(FallbackController::class)->name('api.fallback');
