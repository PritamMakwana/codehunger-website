<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Product;
use App\Mail\LeadSubmitted;
use App\Models\ContactInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Mail\FreeQuoteEmailSendUser;
use Illuminate\Support\Facades\Mail;
use SebastianBergmann\Diff\Exception;
use CodeHunger\Admin\Blog\Models\Blog;
use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\PlanEnquiry\Models\PlanEnquiry;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use CodeHunger\Admin\ProductEnquiry\Models\ProductEnquiry;

class FrontController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display a listing of the resource..
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $blogposts = [];
        // $response = Http::get('https://blog.codehunger.in/wp-json/wp/v2/posts?_embed&per_page=3&page=1');
        // $blogposts = json_decode($response->body());

        // old tag
        // $this->seo()->setTitle('India Leading Website and Mobile App Development Company | Trusted Global Web & App Solutions');
        // $this->seo()->setCanonical(url('/'));
        // \SEOMeta::addKeyword(['India Leading Website Development Company', 'Top Mobile App Development Company in India', 'Best Website and Mobile App Developers India', 'Premier Web and App Development Services India', 'India’s Expert Website & Mobile App Solutions', 'Innovative Web and Mobile App Development India', 'Trusted Website & App Developers in India', 'Top-rated Website and App Development India', 'India’s Top Website and Mobile App Experts', 'Best Indian Web and Mobile App Development Team']);
        // $this->seo()->setDescription('We are Leading website and mobile app development company in Bihar India. We deliver cutting-edge solutions for businesses worldwide. Explore our services for high-quality development and innovation.');

        $this->seo()->setTitle('Top Website & Mobile App Development Company in India | Trusted by USA & UK Clients');
        $this->seo()->setDescription('CodeHunger is a trusted software company in India, offering expert website and mobile app development services to clients in the USA, UK, and globally.');
        $this->seo()->setCanonical(url('/'));
        \SEOMeta::addKeyword([
            'Website Development Company India',
            'Mobile App Developers in India',
            'Custom Web Development Services',
            'Best Laravel Developers India',
            'CodeHunger Pvt. Ltd.',
            'Top App Development Company',
            'Software Company in Bihar',
            'USA UK Client Web Development',
            'Android App Development India',
            'Hire Laravel Experts India'
        ]);


        // latest blogs
        $latestBlogs = Blog::where('is_published', 'true')->orderBy('created_at', 'desc')->take(3)->get();

        // Case Study Blog
        $caseStudyCategory = BlogCategory::where('slug', 'case-study')->firstOrFail();
        $caseStudyblogs = $caseStudyCategory->blogs()->where('is_published', true)->orderBy('created_at', 'desc')->take(4)->get();

        return view('index', compact('blogposts', 'latestBlogs', 'caseStudyblogs'));
    }

    /**
     * Render the resource
     */
    public function getPricingPage()
    {
        $this->seo()->setTitle('Unlock Excellence at the Best Price: Web and Mobile App Development Solution');
        $this->seo()->setCanonical(url('/pricing'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Check our prices for Web and Mobile app development, Digital Marketing, custom website developemnt');
        return view('pages.pricing');
    }

    /**
     * Store a newly submitted Plan contact enquiry.
     *
     * @method POST /submit-plan-contact
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function setPlanContact(Request $request)
    {
        try {
            PlanEnquiry::create($request->all());
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            Log::error('plan contact submission failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }



    /**
     * Render the resource
     */
    public function getServicePage()
    {
        $this->seo()->setTitle('Web Development and Mobile App Service in Bihar India');
        $this->seo()->setCanonical(url('/services'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('We are leading provider of web development, mobile app development, and digital marketing services in India. Transform your online presence with our innovative solutions');
        return view('pages.service');
    }

    /**
     * Render the resource
     */
    public function getAboutUsPage()
    {
        $this->seo()->setTitle('Discover Our Story: Leaders in Web and Mobile App Development');
        $this->seo()->setCanonical(url('/about-us'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Our web development is optimized for search engines to get more website traffic or you can say SEO friendly, for social media and digital marketing');
        return view('pages.about');
    }

    public function getOurProductsPage()
    {
        $products = Product::all();
        $this->seo()->setTitle('Discover Our Story: Leaders in Web and Mobile App Development');
        $this->seo()->setCanonical(url('/our-products'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Our web development is optimized for search engines to get more website traffic or you can say SEO friendly, for social media and digital marketing');
        return view('pages.our-products', compact('products'));
    }


    public function getProductDetailsPage($slug)
    {
        $this->seo()->setTitle('Discover Our Story: Leaders in Web and Mobile App Development');
        $this->seo()->setCanonical(url('/product-details/' . $slug));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Our web development is optimized for search engines to get more website traffic or you can say SEO friendly, for social media and digital marketing');
        $product = Product::where('slug', $slug)->first();
        $relatedproducts = Product::where('id', '!=', $product->id)->take(3)->get();
        return view('pages.product-details', compact('product', 'relatedproducts'));
    }


    /**
     * Store a newly submitted product contact enquiry.
     *
     * @method POST /submit-product-contact
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function setProductContact(Request $request)
    {
        try {
            ProductEnquiry::create($request->all());
            return response()->json(['success' => true], 200);
        } catch (Exception $e) {
            Log::error('Product contact submission failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }


    /**
     * Display a listing of tools.
     * @method GET /free-tools
     */
    public function getFreeToolPage()
    {
        $this->seo()->setTitle('Top Free Business Tools & Services for  ' . date('Y') . ': Boost Productivity & Growth');
        $this->seo()->setCanonical(url('/free-tools'));
        \SEOMeta::addKeyword([
            'Free business tools',
            'Free online services for businesses',
            'Best free tools for startups',
            'Productivity tools for small businesses',
            'Free marketing tools',
            'Business growth tools',
            'Free business software',
            'Essential business tools  ' . date('Y') . ''
        ]);
        $this->seo()->setDescription('Explore the best free tools and services for businesses in  ' . date('Y') . ', designed to boost growth, productivity, and success. Find top-rated software and online platforms to streamline your operations without breaking the bank. Perfect for startups and small businesses looking to scale efficiently.');
        return view('pages.freetools.index');
    }

    /**
     * Render the resource
     */
    public function getOurWorksPage()
    {
        $this->seo()->setTitle('Explore Our Diverse Portfolio: Witness Excellence in Every Project');
        $this->seo()->setCanonical(url('/our-works'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Checkout our latest work for Mobile app development, custom web development, native app development');
        return view('pages.our-works');
    }

    /**
     * Render the resource
     */
    public function getBlogPage()
    {
        $this->seo()->setTitle('Blog');
        $this->seo()->setCanonical(url('/blogs'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Latest Blog for Mobile App Development, Custom website Development, Ecommerce Website');
        return view('pages.blogs');
    }

    /**
     * Render the resource
     */
    public function getContactUsPage()
    {
        $this->seo()->setTitle('Contact Us for Android Application and Native Application');
        $this->seo()->setDescription('Contact us for any kind of website and mobile application service, we develop maintain applications, frameworks or other software components for businesses or consumers.we create static and dynamic website.we create android application, native app creation');
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setCanonical(url('/contact-us'));
        return view('pages.contact-us');
    }

    /**
     * Render the resource
     */
    public function getCareersPage()
    {
        $this->seo()->setTitle('Career');
        $this->seo()->setCanonical(url('/careers'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Looking for job for Website and Mobile App development ?, Apply Now');
        return view('pages.careers');
    }

    /**
     * store the resource in the database
     */
    public function saveContactInfo(Request $request)
    {

        ContactInfo::create($request->except('_token'));

        $UserEmail = $request->input('email');
        $msg_subject = str_replace('-', ' ', $request->input('msg_subject'));

        $requirementData = [
            'Name' => $request->input('name'),
            'Email' => $request->input('email'),
            'Phone Number' => $request->input('phone_number'),
            'Message Subject' => str_replace('-', ' ', $request->input('msg_subject')),
            'Message' => $request->input('message'),
        ];

        $TitleAdmin = $msg_subject . " By Contact Us";
        Mail::to(env('RECIPIENT_EMAIL'))->send(new LeadSubmitted($TitleAdmin, $requirementData, $UserEmail));

        $Title = "Thank You for Contacting Us!";
        $Message = "We have successfully received your message. Our team will review your enquiry and get back to you shortly. We appreciate you reaching out to us and are here to assist with any questions or concerns you may have. If you need immediate support, please don’t hesitate to contact us directly.";

        Mail::to($UserEmail)->send(new FreeQuoteEmailSendUser($Title, $Message, $UserEmail));

        return response()->json(['success' => 'success'], 200);
        //TODO enable email notification
    }

    /**
     * ajax leads data submission
     */

    public function leadsSubmission(Request $request)
    {
        $requirementData = $request->input('requirementData');

        $name = $requirementData['name'];
        $UserEmail = $requirementData['email'];
        $phone = $requirementData['phone'];

        $lead = new Lead;
        $lead->name = $name;
        $lead->phone = $phone;
        $lead->email = $UserEmail;
        $lead->requirements = json_encode($requirementData);
        $lead->save();

        $TitleAdmin = "Lead Submission By Enquiry ";
        Mail::to(env('RECIPIENT_EMAIL'))->send(new LeadSubmitted($TitleAdmin, $requirementData, $UserEmail));

        if (isset($UserEmail)) {
            $Title = "Your Enquiry Has Been Successfully Received";
            $Message = " Thank you for reaching out to us. We have successfully received your enquiry and will get back to you as soon as possible. Please allow some time for our team to review your request. If you have any further questions or need immediate assistance, feel free to contact us directly.";

            Mail::to($UserEmail)->send(new FreeQuoteEmailSendUser($Title, $Message, $UserEmail));
        }

        return response()->json(['message' => 'Lead submitted successfully']);
    }

    /**
     * ajax leads data submission
     */

    public function getFreeQuote(Request $request)
    {
        $requirementData = $request->input('requirementData');
        $UserEmail = $requirementData['email'];
        $UserMobile = $requirementData['mobile'] ?? '';

        $lead = new Lead;
        $lead->name = '';
        $lead->email = $UserEmail;
        $lead->phone = $UserMobile ?? '';
        $lead->requirements = json_encode($requirementData);
        $lead->save();

        $TitleAdmin = "Lead Submission By Get Free Quote";

        Mail::to(env('RECIPIENT_EMAIL'))->send(new LeadSubmitted($TitleAdmin, $requirementData, $UserEmail));

        $Title = "Thank You for Your Quote Request";
        $Message = "Thank you for requesting a free quote from us! We have received your request and our team is reviewing the details. We aim to provide a comprehensive and tailored quote that meets your needs.";

        Mail::to($UserEmail)->send(new FreeQuoteEmailSendUser($Title, $Message, $UserEmail));

        return response()->json(['message' => 'Lead submitted successfully']);
    }

    public function privacyPolicy(Request $request)
    {
        return view('pages.privacy-policy');
    }
}
