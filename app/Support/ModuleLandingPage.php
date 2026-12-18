<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Resolves the first page a user is actually allowed to open.
 * Keep this order aligned with the dashboard sidebar navigation.
 */
class ModuleLandingPage
{
    private const PAGES = [
        'dashboard' => 'dashboard',
        'contact' => 'contacts.index',
        'clients' => 'clients.index',
        'cases' => 'cases.index',
        'courts' => 'courts.index',
        'tasks' => 'tasks.index',
        'hr' => 'hr.index',
        'leaves_request' => 'leaves.mine',
        'leaves_management' => 'leaves.index',
        'permissions' => 'permissions.index',
        'consultations' => 'consultations.index',
        'system' => 'system.index',
    ];

    public static function routeName(User $user): ?string
    {
        foreach (self::PAGES as $module => $routeName) {
            if ($module === 'permissions' && $user->role !== 'admin') {
                continue;
            }

            if ($user->canAccessModule($module) && Route::has($routeName)) {
                return $routeName;
            }
        }

        return null;
    }

    public static function url(User $user): string
    {
        $routeName = self::routeName($user);

        abort_if($routeName === null, 403, 'لا توجد صفحات متاحة لحسابك. تواصل مع مدير النظام لتفعيل صلاحية واحدة على الأقل.');

        return route($routeName);
    }
}
