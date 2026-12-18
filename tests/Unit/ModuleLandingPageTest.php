<?php

namespace Tests\Unit;

use App\Models\User;
use App\Support\ModuleLandingPage;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ModuleLandingPageTest extends TestCase
{
    public function test_user_without_dashboard_permission_is_sent_to_first_allowed_module(): void
    {
        $user = new class extends User {
            public array $allowedModules = ['clients' => true, 'cases' => true];

            public function canAccessModule(string $module): bool
            {
                return $this->allowedModules[$module] ?? false;
            }
        };
        $user->role = 'lawyer';

        $this->assertSame('clients.index', ModuleLandingPage::routeName($user));
    }

    public function test_dashboard_is_selected_when_it_is_the_first_allowed_module(): void
    {
        $user = new class extends User {
            public function canAccessModule(string $module): bool
            {
                return $module === 'dashboard' || $module === 'clients';
            }
        };
        $user->role = 'lawyer';

        $this->assertSame('dashboard', ModuleLandingPage::routeName($user));
    }

    public function test_non_admin_user_cannot_be_landed_on_permissions_even_if_flagged(): void
    {
        $user = new class extends User {
            public function canAccessModule(string $module): bool
            {
                return $module === 'permissions';
            }
        };
        $user->role = 'lawyer';

        $this->assertNull(ModuleLandingPage::routeName($user));
    }

    public function test_user_with_no_allowed_pages_has_no_landing_route(): void
    {
        $user = new class extends User {
            public function canAccessModule(string $module): bool
            {
                return false;
            }
        };
        $user->role = 'accountant';

        $this->assertNull(ModuleLandingPage::routeName($user));
    }
}
