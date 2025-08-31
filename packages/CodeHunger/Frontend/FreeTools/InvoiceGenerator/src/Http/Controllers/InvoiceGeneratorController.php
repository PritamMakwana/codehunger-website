<?php

namespace CodeHunger\Frontend\FreeTools\InvoiceGenerator\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceEmail;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class InvoiceGeneratorController extends Controller
{
    use SEOToolsTrait;

    /**
     * The view for the invoice generator page.
     * @return \Illuminate\View\View The view for the invoice generator page.
     * @method GET /free/invoice-generator
     */
    public function invoiceGeneratorPage()
    {
        $this->seo()->setTitle('Commercial Invoice Generator: Create & Download Professional Bills');
        $this->seo()->setCanonical(url('/free/invoice-generator'));
        SEOMeta::addKeyword([
            'commercial invoice generator',
            'generate bills online',
            'mobile invoice creator',
            'free invoice generator',
            'professional bill maker',
            'business invoice tool',
            'create invoices instantly',
            'downloadable invoice templates',
            'mobile-friendly invoicing',
            'freelancer invoice generator',
            'small business billing tool',
            'online invoice creator',
            'custom invoice generator',
            'automated billing software'
        ]);
        $this->seo()->setDescription('Generate professional commercial invoices instantly with our free online tool. Create, customize, and download bills for your business or freelance work. Mobile-friendly invoice generator with customizable templates for all your billing needs.');
        return view('invoicegenerator::invoice.index');
    }

    /**
     * Invoice generator page with the specified currency and template.
     * @param \Illuminate\Http\Request $request The request object containing currency and template parameters.
     * @return \Illuminate\View\View The view for the invoice generator page with the specified currency and template.
     * @method POST /free/invoice-generator-currency
     */
    public function invoiceGeneratorCurrency(Request $request)
    {
        $currency = $request->input('currency');
        $template = $request->input('template');
        return view('invoicegenerator::invoice.index', compact('currency', 'template'));
    }

    /**
     * Email sending operation and including details of the sent email.
     * @param \Illuminate\Http\Request $request The request object containing email details and PDF file.
     * @return \Illuminate\Http\JsonResponse JSON response indicating the success of the email sending operation and including details of the sent email.
     * @method POST /free/send-invoice-email
     */
    public function sendEmail(Request $request)
    {
        $senderEmail = $request->input('senderEmail');
        $recipientEmail = $request->input('recipientEmail');
        $subject = $request->input('subject');
        $emailMessage = $request->input('emailMessage');
        $pdf = $request->file('invoicePdf');

        Mail::to($recipientEmail)->send(new InvoiceEmail($senderEmail, $subject, $emailMessage, $pdf));

        return response()->json(['senderEmail' => $senderEmail, 'recipientEmail' => $recipientEmail, 'subject' => $subject, 'emailMessage' => $emailMessage, 'message' => 'Invoice email sent successfully!']);
    }
}
