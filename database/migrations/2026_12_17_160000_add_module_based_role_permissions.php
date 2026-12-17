<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Support\ModuleRegistry;

return new class extends Migration
{
    public function up(): void
    {
        ModuleRegistry::ensurePermissions();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Role::with('permissions')->get() as $role) {
            $roleName = strtolower(trim($role->name));

            if (in_array($roleName, ['admin', 'superadmin'], true)) {
                $role->syncPermissions(Permission::all());
                continue;
            }

            $permissionNames = $role->permissions->pluck('name')->all();
            $moduleSlugs = ModuleRegistry::modulesForPermissions($permissionNames);

            foreach ($moduleSlugs as $slug) {
                $marker = ModuleRegistry::marker($slug);
                if (! $role->hasPermissionTo($marker)) {
                    $role->givePermissionTo($marker);
                }
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::where('name', 'like', ModuleRegistry::markerPrefix() . '%')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
