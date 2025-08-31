<?php

namespace CodeHunger\Admin\Users\Http\Controllers;

use App\Models\Admin;
use CodeHunger\Admin\Plans\Models\Plan;
use CodeHunger\Admin\Roles\Models\Role;
use CodeHunger\Admin\Users\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UsersController extends Controller
{
    /**
     * Display a listing of users.
     *
     * @method GET /admin/users
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $users = User::with('role', 'plan')
                ->whereHas('role', function ($query) {
                    $query->where('slug', '!=', 'admin');
                })->get();
            return view('users::user.index', compact('users'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new user.
     *
     * @method GET /admin/users/create
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            $roles = Role::where('slug', '!=', 'admin')->get();
            $plans = Plan::all();
            return view('users::user.add', compact('roles', 'plans'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created user in storage.
     *
     * @method POST /admin/users
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'plan_id' => 'nullable|exists:plans,id',
            'bio' => 'nullable|string',
            'image' => 'nullable|image',
        ]);

        try {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'plan_id' => $request->plan_id,
                'bio' => $request->bio,
            ];

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imageFile = $request->file('image');
                $imageName = time() . '-' . $imageFile->getClientOriginalName();
                $imagePath = 'user-image/' . $imageName;
                $imageFile->move(public_path('storage/user-image'), $imagePath);

                $userData['image'] = $imagePath;
            }

            User::create($userData);

            return redirect()->route('admin.users.index')->with('message', 'User created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified user.
     *
     * @method GET /admin/users/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);
            $roles = Role::where('slug', '!=', 'admin')->get();
            $plans = Plan::all();
            return view('users::user.edit', compact('user', 'roles', 'plans'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified user in storage.
     *
     * @method PUT /admin/users/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'role_id' => 'required|exists:roles,id',
                'plan_id' => 'nullable|exists:plans,id',
                'bio' => 'nullable|string',
                'image' => 'nullable|image',
            ]);

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'plan_id' => $request->plan_id,
                'bio' => $request->bio,
            ];

            $user = User::findOrFail($id);

            $imagePath = null;
            // Handle image Upload
            if ($request->hasFile('image')) {
                // Delete the old image
                if ($user->image) {
                    if (file_exists(public_path('storage/' . $user->image))) {
                        unlink(public_path('storage/' . $user->image));
                    }
                }

                $imageFile = $request->file('image');
                $imageName = time() . '-' . $imageFile->getClientOriginalName();
                $imagePath = 'user-image/' . $imageName;
                $imageFile->move(public_path('storage/user-image'), $imagePath);
                $userData['image'] = $imagePath;
            }

            $user->update($userData);

            return redirect()->route('admin.users.index')->with('message', 'User updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     *
     * @method Get /admin/users/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->image) {
                $imagePath = public_path('storage/' . $user->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $user->delete();

            return redirect()->route('admin.users.index')->with('message', 'User deleted successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
