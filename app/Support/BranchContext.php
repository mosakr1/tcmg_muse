<?php

namespace App\Support;

use Illuminate\Support\Facades\Session;

class BranchContext
{
    public const COUNTRIES = ['مصر', 'السعودية', 'الإمارات'];
    public const ALL = 'الكل';


    public static function current(): string
    {
        $user = auth()->user();
        if (!$user)
            return 'مصر';

        if ($user->role === 'admin') {
            $selected = Session::get('active_country', self::ALL);
            return in_array($selected, [...self::COUNTRIES, self::ALL], true) ? $selected : self::ALL;
        }

        return in_array($user->country, self::COUNTRIES, true) ? $user->country : 'مصر';
    }

    /** Whether the current user may access a record belonging to $branch. Null = no branch office (admin viewing all branches only). */
    public static function canAccessBranch(?string $branch): bool
    {
        $current = self::current();
        if ($current === self::ALL) return true;
        return $branch !== null && $current === $branch;
    }

    public static function forNewRecord(): string
    {
        $country = self::current();
        return $country === self::ALL ? (auth()->user()?->country ?: 'مصر') : $country;
    }
}
