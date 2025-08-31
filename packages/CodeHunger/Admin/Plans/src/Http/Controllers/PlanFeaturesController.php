<?php

namespace CodeHunger\Admin\Plans\Http\Controllers;

use CodeHunger\Admin\Plans\Models\PlanFeature;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PlanFeaturesController extends Controller
{
    /**
     * Display the form for creating a new feature for a specific plan.
     *
     * @method GET /admin/plans/features/create/{planId}
     * @param int $planId The ID of the plan to add features to.
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create($planId)
    {
        try {
            return view('plans::plans-features.add', compact('planId'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Store a newly created feature in the database.
     *
     * @method POST /admin/plans/features
     * @param \Illuminate\Http\Request $request The request object containing feature data.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'feature_name' => 'required|string|max:255',
            'feature_value' => 'required|numeric',
        ]);

        try {
            PlanFeature::create($validated);
            return redirect()->route('admin.plans.view', $validated['plan_id'])
                ->with('success', 'Feature added successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Display the form for editing an existing feature.
     *
     * @method GET /admin/plans/features/{id}/edit
     * @param int $id The ID of the feature to edit.
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        try {
            $planFeature = PlanFeature::findOrFail($id);
            return view('plans::plans-features.edit', compact('planFeature'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Update the specified feature in the database.
     *
     * @method PUT /admin/plans/features/{id}
     * @param \Illuminate\Http\Request $request The request object containing updated feature data.
     * @param int $id The ID of the feature to update.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'feature_name' => 'required|string|max:255',
            'feature_value' => 'required|numeric',
        ]);

        try {
            $planFeature = PlanFeature::findOrFail($id);
            $planFeature->update($validated);

            return redirect()->route('admin.plans.view', $planFeature->plan_id)
                ->with('success', 'Feature updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified feature from the database.
     * @method GET /admin/plans/features/delete/{id}
     * @param int $id The ID of the feature to delete.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $planFeature = PlanFeature::findOrFail($id);
            $planFeature->delete();
            return redirect()->route('admin.plans.view', $planFeature->plan_id)
                ->with('success', 'Feature deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
