<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function tweet()
    {
        return $this->belongsTo(Tweet::class);
    }

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }
}