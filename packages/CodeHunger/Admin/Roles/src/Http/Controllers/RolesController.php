<?php

namespace CodeHunger\Admin\Roles\Http\Controllers;

use CodeHunger\Admin\Roles\Models\Role;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RolesController extends Controller
{
    /**
     * Display a listing of the roles.
     *
     * @method GET/admin/roles
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $roles = Role::get();
            return view('roles::roles.index', compact('roles'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new role.
     *
     * @method GET /admin/roles/create
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create()
    {
        try {
            return view('roles::roles.add');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created role in storage.
     *
     * @method POST /admin/roles
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        try {
            Role::create($request->only('name'));
            return redirect()->route('admin.roles.index')->with('message', 'Role created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified role.
     *
     * @method GET /admin/roles/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        try {
            $role = Role::findOrFail($id);
            return view('roles::roles.edit', compact('role'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Update the specified role in storage.
     *
     * @method PUT /admin/roles/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $role = Role::findOrFail($id);
            $role->update($request->only('name'));
            return redirect()->route('admin.roles.index')->with('message', 'Role updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified role from storage.
     *
     * @method GET /admin/roles/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $role->delete();
            return redirect()->route('admin.roles.index')->with('message', 'Role deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
