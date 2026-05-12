<?php

use App\Http\Controllers\PDFController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/download-cv', [PDFController::class, 'downloadCV'])->name('download.cv');