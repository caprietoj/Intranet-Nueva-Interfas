<?php

namespace App\Support;

use Spatie\Permission\Models\Permission;

class ModuleRegistry
{
    private const KPI_MODULES = [
        'kpis_enfermeria',
        'kpis_compras',
        'kpis_rrhh',
        'kpis_sistemas',
        'kpis_contabilidad',
    ];

    private const AUTO_PERMISSIONS_BY_MODULE_PREFIX = [
        'kpis_' => ['view.kpis'],
    ];

    public static function modules(): array
    {
        return config('modules.modules', []);
    }

    public static function markerPrefix(): string
    {
        return config('modules.marker_prefix', 'module.');
    }

    public static function marker(string $slug): string
    {
        return self::markerPrefix() . $slug;
    }

    public static function markers(): array
    {
        return array_map(
            fn (string $slug) => self::marker($slug),
            array_keys(self::modules())
        );
    }

    public static function granularPermissions(): array
    {
        $permissions = [];

        foreach (self::modules() as $module) {
            foreach ($module['permissions'] ?? [] as $permission) {
                $permissions[$permission] = true;
            }
        }

        return array_keys($permissions);
    }

    public static function allPermissionNames(): array
    {
        return array_values(array_unique(array_merge(
            self::granularPermissions(),
            self::markers()
        )));
    }

    public static function permissionsForModules(array $slugs): array
    {
        $modules = self::modules();
        $permissions = [];

        foreach ($slugs as $slug) {
            if (! isset($modules[$slug])) {
                continue;
            }

            foreach ($modules[$slug]['permissions'] ?? [] as $permission) {
                $permissions[$permission] = true;
            }

            foreach (self::AUTO_PERMISSIONS_BY_MODULE_PREFIX as $prefix => $autoPermissions) {
                if (str_starts_with($slug, $prefix)) {
                    foreach ($autoPermissions as $permission) {
                        $permissions[$permission] = true;
                    }
                }
            }
        }

        return array_keys($permissions);
    }

    /**
     * Permisos que se guardan en el rol: marcadores de módulo + permisos
     * granulares necesarios para que rutas, middlewares y políticas existentes
     * sigan funcionando.
     */
    public static function permissionsForSelection(array $slugs): array
    {
        $markers = [];

        foreach ($slugs as $slug) {
            if (isset(self::modules()[$slug])) {
                $markers[] = self::marker($slug);
            }
        }

        return array_values(array_unique(array_merge(
            $markers,
            self::permissionsForModules($slugs)
        )));
    }

    /**
     * Determina los módulos de un rol. Si el rol ya tiene marcadores de módulo,
     * se usan estos; si es un rol legado, se infieren desde sus permisos.
     */
    public static function modulesForPermissions(array $permissionNames): array
    {
        $permissionSet = array_flip($permissionNames);
        $selected = [];

        foreach (self::modules() as $slug => $module) {
            if (isset($permissionSet[self::marker($slug)])) {
                $selected[] = $slug;
            }
        }

        if (! empty($selected)) {
            return $selected;
        }

        foreach (self::modules() as $slug => $module) {
            foreach ($module['permissions'] ?? [] as $permission) {
                if (isset($permissionSet[$permission])) {
                    $selected[] = $slug;
                    break;
                }
            }
        }

        return $selected;
    }

    /**
     * Módulos que otorgan un permiso/ability concreto (para Gate::before).
     */
    public static function modulesForAbility(string $ability): array
    {
        static $map = null;

        if ($map === null) {
            $map = [];
            foreach (self::modules() as $slug => $module) {
                foreach ($module['permissions'] ?? [] as $permission) {
                    $map[$permission][] = $slug;
                }
            }
        }

        return $map[$ability] ?? [];
    }

    public static function ensurePermissions(): void
    {
        $guard = config('auth.defaults.guard', 'web');

        foreach (self::allPermissionNames() as $name) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => $guard]
            );
        }
    }
}
