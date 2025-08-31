<?php

namespace CodeHunger\Admin\ProductEnquiry\Http\Controllers;

use CodeHunger\Admin\ProductEnquiry\Models\ProductEnquiry;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductEnquiryController extends Controller
{

    /**
     * Display a listing of product enquiries.
     *
     * @method GET /admin/product-enquiry
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $productEnquiries = ProductEnquiry::with('product')->get();
            return view('product-enquiry::product-enquiry.index', compact('productEnquiries'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show details for a specific product enquiry.
     *
     * @method GET /admin/product-enquiry/{id}/view
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function view($id)
    {
        try {
            $enquiry = ProductEnquiry::with('product')->findOrFail($id);
            return view('product-enquiry::product-enquiry.view', compact('enquiry'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete a product enquiry.
     *
     * @method GET /admin/product-enquiry/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $enquiry = ProductEnquiry::findOrFail($id);
            $enquiry->delete();
            return redirect()->route('admin.product.enquiry.index')->with('message', 'Enquiry deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
