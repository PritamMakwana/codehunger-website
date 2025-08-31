<?php

namespace CodeHunger\Admin\Plans\Http\Controllers;

use CodeHunger\Admin\Plans\Models\Plan;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PlansController extends Controller
{

    /**
     * Display a listing of the plans.
     *
     * @method GET /admin/plans
     * @param void
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $plans = Plan::orderBy('created_at', 'desc')->get();
            return view('plans::plans.index', compact('plans'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new plan.
     *
     * @method GET /admin/plans/create
     * @param void
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create()
    {
        try {
            return view('plans::plans.add');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created plan in the database.
     *
     * @method POST /admin/plans
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'billing_cycle_status' => 'required|in:monthly,yearly',
        ]);

        try {
            Plan::create($request->only(['name', 'description', 'price', 'billing_cycle_status']));
            return redirect()->route('admin.plans.index')->with('message', 'Plan created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified plan.
     *
     * @method GET /admin/plans/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        try {
            $plan = Plan::findOrFail($id);
            return view('plans::plans.edit', compact('plan'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified plan in the database.
     *
     * @method PUT /admin/plans/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'billing_cycle_status' => 'required|in:monthly,yearly',
        ]);

        try {
            $plan = Plan::findOrFail($id);
            $plan->update($request->only(['name', 'description', 'price', 'billing_cycle_status']));
            return redirect()->route('admin.plans.index')->with('message', 'Plan updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Remove the specified plan from storage.
     *
     * @method GET /admin/plans/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $plan = Plan::findOrFail($id);
            $plan->delete();
            return redirect()->route('admin.plans.index')->with('message', 'Plan deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for view the specified plan.
     *
     * @method GET /admin/plans/{id}/view
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function view($id)
    {
        try {
            $plan = Plan::findOrFail($id);
            return view('plans::plans.view', compact('plan'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
