<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReceiptController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/receipt/{id}', [ReceiptController::class, 'show'])->name('receipt.show');
