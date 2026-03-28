<?php

use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

// Inquiries Related API Routes
Route::post('/inquiries', [InquiryController::class, 'store']);
Route::get('/inquiries', [InquiryController::class, 'index']);
Route::get('/inquiries/{id}', [InquiryController::class, 'show']);