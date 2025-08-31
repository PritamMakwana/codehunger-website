<?php

namespace CodeHunger\Admin\Roles\Http\Controllers;

use CodeHunger\Admin\Roles\Models\Role;
use CodeHunger\Admin\Roles\Models\RolePermission;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RolePermissionsController extends Controller
{

    /**
     * Display the list of roles.
     *
     * @method GET /admin/role-permissions
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $roles = Role::get();
            return view('roles::role-permissions.index', compact('roles'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to edit role permissions.
     *
     * @method GET /admin/role-permissions/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $role = Role::findOrFail($id);

            $permissions = RolePermission::where('role_id', $id)->get();
            $role_permissions = [];
            foreach ($permissions as $items) {
                $role_permissions[] = $items['route_name'];
            }
            return view('roles::role-permissions.edit', compact('role', 'role_permissions'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update role permissions in the database.
     *
     * @method POST /admin/role-permissions/update
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'permission' => 'array',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            RolePermission::where('role_id', $request->id)->delete();
            if (!empty($request->permission)) {
                DB::transaction(function () use ($request) {
                    RolePermission::where('role_id', $request->id)->delete();
                    foreach ($request->permission as $item) {
                        RolePermission::create([
                            'role_id' => $request->id,
                            'route_name' => $item,
                        ]);
                    }
                });
            }
            return redirect()->route('admin.role.permissions.index')->with('success', "Role Permissions Updated");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
