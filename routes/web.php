<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TweetController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('tweets.index');
    }

    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/tweets', [TweetController::class, 'index'])->name('tweets.index');
    Route::post('/tweets', [TweetController::class, 'store'])->name('tweets.store');
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy'])->name('tweets.destroy');

    Route::get('/explore', [ExploreController::class, 'index'])->name('explore.index');

    Route::post('/tweets/{tweet}/like', [LikeController::class, 'like'])->name('tweets.like');
    Route::post('/tweets/{tweet}/dislike', [LikeController::class, 'dislike'])->name('tweets.dislike');

    Route::post('/tweets/{tweet}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/profiles/{user}/edit', [ProfileController::class, 'edit'])->name('profiles.edit');
    Route::patch('/profiles/{user}', [ProfileController::class, 'update'])->name('profiles.update');

    Route::post('/profiles/{user}/follow', [FollowController::class, 'store'])->name('profiles.follow');
    Route::delete('/profiles/{user}/follow', [FollowController::class, 'destroy'])->name('profiles.unfollow');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/tweets/{tweet}/comments', [CommentController::class, 'list'])->name('comments.list');

    Route::get('/tweets/{tweet}/card', [TweetController::class, 'card'])->name('tweets.card');
});

Route::get('/profiles/{user}', [ProfileController::class, 'show'])->name('profiles.show');

require __DIR__.'/auth.php';