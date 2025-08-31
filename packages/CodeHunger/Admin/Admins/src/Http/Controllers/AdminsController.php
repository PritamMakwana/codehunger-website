<?php

namespace CodeHunger\Admin\Admins\Http\Controllers;

use App\Models\Admin;
use CodeHunger\Admin\Roles\Models\Role;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class AdminsController extends Controller
{

    /**
     * Display a listing of admins.
     *
     * @method GET /admin/admins
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $admins = Admin::with('role')
                ->whereHas('role', function ($query) {
                    $query->where('slug', '!=', 'admin');
                })->get();
            return view('admins::admins.index', compact('admins'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new admins.
     *
     * @method GET /admin/admins/create
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            $roles = Role::where('slug', '!=', 'admin')->get();
            return view('admins::admins.add', compact('roles'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|',
            'role_id' => 'required|exists:roles,id',
        ]);
        try {
            Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $request->role_id,
            ]);

            return redirect()->route('admin.admins.index')->with('message', 'Admin created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created user in storage.
     *
     * @method POST /admin/admins
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        try {
            $user = Admin::findOrFail($id);
            $roles = Role::where('slug', '!=', 'admin')->get();
            return view('admins::admins.edit', compact('user', 'roles'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified user.
     *
     * @method GET /admin/admins/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        try {
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:admins,email,' . $admin->id,
                'password' => 'nullable|string',
                'role_id' => 'nullable|exists:roles,id',
            ]);

            $admin->update([
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'password' => $request->password ? Hash::make($request->password) : $admin->password,
            ]);

            return redirect()->route('admin.admins.index')->with('message', 'Admin updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     *
     * @method GET /admin/admins/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->delete();

            return redirect()->route('admin.admins.index')->with('message', 'Admin deleted successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
