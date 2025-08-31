<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use CodeHunger\Admin\Blog\Models\Blog;
use Illuminate\Support\Facades\Response;

class SiteMapController extends Controller
{

    /**
     * Generate the main sitemap index.
     *
     * @method GET /sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $host = request()->getSchemeAndHttpHost();
        $lastModDate = Carbon::now()->toAtomString();

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $categories = ['pages', 'products', 'free-tools', 'blogs'];
        foreach ($categories as $cat) {
            $sitemap .= '<sitemap>';
            $sitemap .= '<loc>' . $host . '/' . $cat . '/sitemap.xml</loc>';
            $sitemap .= '<lastmod>' . $lastModDate . '</lastmod>';
            $sitemap .= '</sitemap>';
        }

        $sitemap .= '</sitemapindex>';

        return response($sitemap, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for static pages.
     *
     * @method GET /pages.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function pages()
    {
        $host = request()->getSchemeAndHttpHost() . '/';
        $lastModDate = Carbon::now()->toAtomString();

        $urls = [
            '',
            'pricing',
            'services',
            'services/website-development',
            'services/android-app-development',
            'services/computer-application-development',
            'services/digital-marketing',
            'hire/laravel-developer',
            'hire/android-developer',
            'hire/flutter-developer',
            'hire/vue-js-developer',
            'hire/react-native-developer',
            'hire/digital-marketer',
            'hire/fullstack-developer',
            'hire/php-developer',
            'about-us',
            'our-works',
            'contact-us',
            'careers',
            'our-products',
            'free-tools',
            'our-blogs'
        ];

        $sitemap = $this->buildXml($urls, $host, $lastModDate, 0.8);
        return response($sitemap, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for products.
     *
     * @method GET /products.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function products()
    {
        $host = request()->getSchemeAndHttpHost() . '/';
        $lastModDate = Carbon::now()->toAtomString();

        $products = Product::pluck('slug');
        $urls = $products->map(fn($slug) => 'product-details/' . $slug)->toArray();

        $sitemap = $this->buildXml($urls, $host, $lastModDate, 0.7);
        return response($sitemap, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for free tools.
     *
     * @method GET /free-tools.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function freeTools()
    {
        $host = request()->getSchemeAndHttpHost() . '/';
        $lastModDate = Carbon::now()->toAtomString();

        $tools = [
            'free/robots-generator',
            'free/qrcode-generator',
            'free/upi-generator',
            'free/gst-calculator',
            'free/barcode-generator',
            'free/youtube-seo-optimizer',
            'free/paypal-fee-calculator-for-sellers-and-international-transactions',
            'free/upwork-fee-calculator',
            'free/stripe-fee-calculator-for-seller-fees',
            'free/invoice-generator',
            'free/php-online-compiler',
            'free/css-online-compiler',
            'free/javascript-online-compiler',
            'free/incometax-calculator',
            'free/bmi-calculator',
            'free/password-strength-check',
            'free/timezone-converter',
            'free/age-calculator',
            'free/color-picker',
            'free/website-scrapper',

            'free/ai-text-summarizer',
            'free/ai-blog-title-generator',
            'free/ai-code-explainer',
            'free/ai-cover-letter-generator',
            'free/ai-tweet-generator',
            'free/website-design-cost-calculator',
            'free/android-app-cost-estimator',
            'free/digital-marketing-cost-estimator',

            'free/image-to-base64-converter',
            'free/png-to-jpg-converter',
            'free/image-resizer',
            'free/webp-converter',
            'free/image-compressor',

            'free/combine-pdf-files-free-tool',
            'free/rotate-pages-in-pdf-free',

            'free/check-grammar-free-tool',
            'free/free-sentence-rephraser-tool',
            'free/online-word-counter-free',
            'free/content-readability-check-free',
            'free/free-plagiarism-check-online',

            'free-online-invoice-generator',
            'free-online-purchase-order-generator',
            'free-online-quote-generator',

            'free/pick-colors-online-free',
            'free/free-gradient-css-maker',
            'free/generate-color-palettes-free',
            'free/check-color-contrast-free',
            'free/hex-to-rgb-free-convertor',

            'free/scan-broken-links-free',
            'free/test-page-speed-free-online',
            'free/mobile-responsiveness-check-free',
            'free/analyze-meta-tags-free',
            'free/sitemap-checker-free-tool',

            'free/text-case-converter-free',
            'free/free-duplicate-line-cleaner',
            'free/reverse-your-text-free-tool',

        ];

        $sitemap = $this->buildXml($tools, $host, $lastModDate, 0.8);
        return response($sitemap, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate the sitemap for blogs.
     *
     * @method GET /blogs.sitemap.xml
     * @return \Illuminate\Http\Response
     */
    public function blogs()
    {
        $host = request()->getSchemeAndHttpHost() . '/';
        $lastModDate = Carbon::now()->toAtomString();

        $blogs = Blog::pluck('slug');
        $urls = $blogs->map(fn($slug) => 'blog/' . $slug)->toArray();

        $sitemap = $this->buildXml($urls, $host, $lastModDate, 0.8);
        return response($sitemap, 200)->header('Content-Type', 'application/xml');
    }

    /**
     * Build the XML string for a set of URLs.
     *
     * @method Internal helper
     * @param array $urls
     * @param string $host
     * @param string $lastModDate
     * @param float $priority
     * @return string
     */
    private function buildXml(array $urls, string $host, string $lastModDate, float $priority): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($host . $url, ENT_XML1, 'UTF-8') . '</loc>';
            $xml .= '<lastmod>' . $lastModDate . '</lastmod>';
            $xml .= '<priority>' . number_format($priority, 1) . '</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';
        return $xml;
    }

    public function ads()
    {
        $adsContent = "google.com, pub-8475359085748868, DIRECT, f08c47fec0942fa0";
        return Response::make($adsContent, 200, ['Content-Type' => 'text/plain']);
    }
}
