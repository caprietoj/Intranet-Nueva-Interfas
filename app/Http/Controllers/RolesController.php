<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Support\ModuleRegistry;

class RolesController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $modules = ModuleRegistry::modules();
        $roleModules = [];

        foreach ($roles as $role) {
            $roleModules[$role->id] = ModuleRegistry::modulesForPermissions(
                $role->permissions->pluck('name')->all()
            );
        }

        return view('admin.roles.index', compact('roles', 'modules', 'roleModules'));
    }

    public function create()
    {
        $modules = ModuleRegistry::modules();

        return view('admin.roles.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $moduleKeys = array_keys(ModuleRegistry::modules());

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'modules' => 'required|array|min:1',
            'modules.*' => ['string', Rule::in($moduleKeys)],
        ], [
            'modules.required' => 'Selecciona al menos un módulo para el rol.',
            'modules.min' => 'Selecciona al menos un módulo para el rol.',
        ]);

        ModuleRegistry::ensurePermissions();

        $role = Role::create(['name' => $data['name']]);
        $role->syncPermissions(ModuleRegistry::permissionsForSelection($data['modules']));

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Rol creado exitosamente');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $modules = ModuleRegistry::modules();
        $selectedModules = ModuleRegistry::modulesForPermissions(
            $role->permissions->pluck('name')->all()
        );

        return view('admin.roles.edit', compact('role', 'modules', 'selectedModules'));
    }

    public function update(Request $request, $id)
    {
        $moduleKeys = array_keys(ModuleRegistry::modules());

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'modules' => 'required|array|min:1',
            'modules.*' => ['string', Rule::in($moduleKeys)],
        ], [
            'modules.required' => 'Selecciona al menos un módulo para el rol.',
            'modules.min' => 'Selecciona al menos un módulo para el rol.',
        ]);

        ModuleRegistry::ensurePermissions();

        $role = Role::findOrFail($id);
        $role->update(['name' => $data['name']]);

        if (in_array(strtolower($role->name), ['admin', 'superadmin'], true)) {
            $modules = array_keys(ModuleRegistry::modules());
        } else {
            $modules = $data['modules'];
        }

        $role->syncPermissions(ModuleRegistry::permissionsForSelection($modules));

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Rol eliminado exitosamente');
    }
}
