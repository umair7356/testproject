<?php
use App\Http\Controllers\BoxController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/colors', [BoxController::class, 'getColors']);
Route::get('/boxes', [BoxController::class, 'getBoxes']);
Route::post('/shuffle', [BoxController::class, 'shuffleColors']);
Route::post('/sort', [BoxController::class, 'sortBoxes']);