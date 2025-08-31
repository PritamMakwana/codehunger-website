<?php

namespace App\Http\Controllers\WebsiteServices;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class CustomEcommerceController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the Custom E-Commerce Website Development service page.
     *
     * @method GET /services/custom-e-commerce-website-development
     * @return \Illuminate\View\View
     */
    public function customEcommerceWebsiteDevelopment()
    {
        $this->seo()->setTitle('Custom E‑commerce Website Development Services | CodeHunger Pvt. Ltd.');
        $this->seo()->setCanonical(url('/services/custom-e-commerce-website-development'));
        $this->seo()->setDescription('Boost your online business with our custom e‑commerce website development services. We build fast, secure, scalable online stores tailored to your brand and customers.');

        \SEOMeta::addKeyword([
            'custom e-commerce development',
            'e-commerce website design',
            'e-commerce development company',
            'hire e-commerce developer',
            'online store development',
            'laravel e-commerce',
            'headless e-commerce',
            'multi-vendor e-commerce',
            'secure payment integration',
            'shopping cart development',
            'e-commerce SEO',
            'responsive e-commerce design',
            'PWA e-commerce',
            'e-commerce UX design',
            'CodeHunger Bihar',
            'custom e-commerce solutions',
            'Bihar e-commerce development',
            'e-commerce website India',
            'custom online store',
            'WooCommerce',
            'Shopify custom development',
            'Magento developers',
            'Laravel e-commerce app',
            'e-commerce API integration',
            'fast loading e-commerce',
            'scalable e-commerce website'
        ]);
        return view('pages.services.website-development.website-services.custom-e-commerce-website-development.index');
    }
}
