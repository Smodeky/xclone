<?php

namespace App\Models;

use App\Models\Concerns\Followable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use Followable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tweets()
    {
        return $this->hasMany(Tweet::class)->latest();
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function timeline()
    {
        $followedUserIds = $this->follows()->pluck('users.id')->push($this->id);

        return Tweet::query()
            ->whereIn('user_id', $followedUserIds)
            ->with(['user', 'comments.user'])
            ->withLikes()
            ->latest('id')
            ->paginate(50);
    }

    public function path(string $append = ''): string
    {
        $path = route('profiles.show', $this);

        return $append ? "{$path}/{$append}" : $path;
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->avatar
                ? asset('storage/' . $this->avatar)
                : asset('images/default-avatar.jpeg'),
        );
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->whereNull('read_at')->latest();
    }
}