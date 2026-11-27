<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostVoteController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\TopicModerationController;
use App\Http\Controllers\TopicVoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/suche', SearchController::class)->name('search');
Route::get('/tische/{category}', [CategoryController::class, 'show'])->name('tables.show');
Route::get('/plausch/{topic}', [TopicController::class, 'show'])->name('topics.show');

Route::middleware('guest')->group(function (): void {
    Route::post('/beitreten', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register');
    Route::post('/eintreten', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/verabschieden', [AuthController::class, 'logout'])->name('logout');

    Route::post('/plausch', [TopicController::class, 'store'])
        ->middleware('throttle:create-topic')
        ->name('topics.store.global');
    Route::post('/tische/{category}/plausch', [TopicController::class, 'store'])
        ->middleware('throttle:create-topic')
        ->name('topics.store');
    Route::patch('/plausch/{topic}', [TopicController::class, 'update'])->name('topics.update');
    Route::delete('/plausch/{topic}', [TopicController::class, 'destroy'])->name('topics.destroy');
    Route::patch('/plausch/{topic}/herzensplausch', [TopicModerationController::class, 'togglePin'])->name('topics.pin');
    Route::patch('/plausch/{topic}/archivieren', [TopicModerationController::class, 'lock'])->name('topics.lock');
    Route::patch('/plausch/{topic}/oeffnen', [TopicModerationController::class, 'unlock'])->name('topics.unlock');
    Route::post('/plausch/{topic}/wertschatzen', TopicVoteController::class)->name('topics.vote');

    Route::post('/plausch/{topic}/wortmeldung', [PostController::class, 'store'])
        ->middleware('throttle:create-post')
        ->name('posts.store');
    Route::patch('/wortmeldung/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/wortmeldung/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/wortmeldung/{post}/wertschatzen', PostVoteController::class)->name('posts.vote');
});

Route::fallback(fn () => abort(404));
