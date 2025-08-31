<?php

namespace CodeHunger\Admin\PlanEnquiry\Http\Controllers;

use CodeHunger\Admin\PlanEnquiry\Models\PlanEnquiry;
use CodeHunger\Admin\ProductEnquiry\Models\ProductEnquiry;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PlanEnquiryController extends Controller
{

    /**
     * Display a listing of plan enquiries.
     *
     * @method GET /admin/plan-enquiry
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $planEnquiries = PlanEnquiry::get();
            return view('plan-enquiry::plan-enquiry.index', compact('planEnquiries'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show details for a specific plan enquiry.
     *
     * @method GET /admin/plan-enquiry/{id}/view
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function view($id)
    {
        try {
            $enquiry = PlanEnquiry::findOrFail($id);
            return view('plan-enquiry::plan-enquiry.view', compact('enquiry'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a plan enquiry.
     *
     * @method GET /admin/plan-enquiry/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $enquiry = PlanEnquiry::findOrFail($id);
            $enquiry->delete();
            return redirect()->route('admin.plan.enquiry.index')->with('message', 'Enquiry deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
