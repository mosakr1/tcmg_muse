<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roleModules = [
            'lawyer' => ['dashboard', 'contact', 'clients', 'cases', 'courts', 'tasks', 'leaves_request', 'consultations'],
            'legal_consultant' => ['dashboard', 'contact', 'clients', 'cases', 'leaves_request', 'consultations'],
            'admin_staff' => ['dashboard', 'contact', 'clients', 'cases', 'courts', 'tasks', 'hr', 'leaves_request', 'consultations'],
            'accountant' => ['dashboard', 'clients', 'cases'],
            'secretary' => ['dashboard', 'contact', 'clients', 'courts', 'tasks', 'leaves_request'],
        ];
        $modules = ['dashboard', 'contact', 'clients', 'cases', 'courts', 'tasks', 'hr', 'leaves', 'permissions', 'consultations', 'system', 'leaves_request', 'leaves_management'];

        foreach ($roleModules as $role => $allowedModules) {
            foreach ($modules as $module) {
                RolePermission::firstOrCreate(['role' => $role, 'module' => $module], [
                    'allowed' => in_array($module, $allowedModules, true),
                ]);
            }
        }

        $email = env('TCMG_ADMIN_EMAIL');
        $password = env('TCMG_ADMIN_PASSWORD');
        if ($email && $password) {
            User::firstOrCreate(['email' => $email], [
                'name' => env('TCMG_ADMIN_NAME', 'System Administrator'),
                'username' => env('TCMG_ADMIN_USERNAME', 'admin'),
                'password' => Hash::make($password),
                'role' => 'admin', 'is_active' => true, 'country' => 'مصر',
            ]);
        }
    }
}
