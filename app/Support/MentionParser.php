<?php

namespace App\Support;

use App\Models\User;

class MentionParser
{
    public static function usernamesFromText(string $text): array
    {
        preg_match_all('/@([A-Za-z0-9_]+)/', $text, $matches);

        return collect($matches[1] ?? [])
            ->map(fn ($username) => trim($username))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public static function usersFromText(string $text)
    {
        $usernames = self::usernamesFromText($text);

        if (empty($usernames)) {
            return collect();
        }

        return User::query()
            ->whereIn('username', $usernames)
            ->get();
    }

    public static function linkify(string $text): string
    {
        return preg_replace_callback(
            '/@([A-Za-z0-9_]+)/',
            function ($matches) {
                $username = $matches[1];
                $url = route('profiles.show', $username);

                return '<a href="' . e($url) . '" class="font-medium text-indigo-600 hover:text-indigo-500">@' . e($username) . '</a>';
            },
            e($text)
        );
    }
}