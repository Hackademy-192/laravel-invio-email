<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TravelController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/viaggi', [TravelController::class, 'index'])->name('travels.index');
Route::get('/viaggi/{id}', [TravelController::class, 'show'])->name('travels.show');
Route::get('/prenota', [TravelController::class, 'booking'])->name('travels.booking');

Route::post('/prenota', [TravelController::class, 'book'])->name('travels.book');