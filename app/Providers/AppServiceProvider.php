<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Tweet;
use App\Models\User;
use App\Policies\CommentPolicy;
use App\Policies\TweetPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Tweet::class, TweetPolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);
    }
}