<?php

namespace App\Policies;

use App\Models\Tweet;
use App\Models\User;

class TweetPolicy
{
    public function delete(User $authUser, Tweet $tweet): bool
    {
        return $authUser->is($tweet->user);
    }
}