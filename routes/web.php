<?php

use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('feedback.form');
});

Route::get('/feedback', [FeedbackController::class, 'showForm'])->name('feedback.form');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/dashboard', [FeedbackController::class, 'dashboard'])->name('feedback.dashboard');
Route::patch('/feedback/{id}/reviewed', [FeedbackController::class, 'markReviewed'])->name('feedback.markReviewed');
