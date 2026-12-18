<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Existing leave access becomes request-only; management is opt-in and admin-only by default.
        foreach (DB::table('role_permissions')->where('module', 'leaves')->get() as $permission) {
            DB::table('role_permissions')->updateOrInsert(
                ['role' => $permission->role, 'module' => 'leaves_request'],
                ['allowed' => $permission->allowed, 'created_at' => now(), 'updated_at' => now()]
            );
        }
        foreach (DB::table('user_permissions')->where('module', 'leaves')->get() as $permission) {
            DB::table('user_permissions')->updateOrInsert(
                ['user_id' => $permission->user_id, 'module' => 'leaves_request'],
                ['allowed' => $permission->allowed, 'created_at' => now(), 'updated_at' => now()]
            );
        }
        foreach (DB::table('role_permissions')->distinct()->pluck('role') as $role) {
            DB::table('role_permissions')->updateOrInsert(
                ['role' => $role, 'module' => 'leaves_management'],
                ['allowed' => false, 'created_at' => now(), 'updated_at' => now()]
            );
        }
        DB::table('role_permissions')->where('module', 'leaves')->update(['allowed' => false]);
    }

    public function down(): void
    {
        DB::table('role_permissions')->whereIn('module', ['leaves_request', 'leaves_management'])->delete();
        DB::table('user_permissions')->whereIn('module', ['leaves_request', 'leaves_management'])->delete();
    }
};
