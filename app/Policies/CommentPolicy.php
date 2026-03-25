<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function delete(User $authUser, Comment $comment): bool
    {
        return $authUser->is($comment->user);
    }
}