<?php

namespace CodeHunger\Frontend\FreeTools\BulkTools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class BulkToolsPageController extends Controller
{
    use SEOToolsTrait;

    /**
     * "Income Tax Calculator" page.
     * @return \Illuminate\View\View The view for the Income Tax calculator page..
     * @method GET /free/income-tax-calculator
     */
    public function BMICalculatorPage()
    {
        $this->seo()->setTitle('Free BMI Calculator: Calculate Your Body Mass Index');
        $this->seo()->setCanonical(url('/free/bmi-calculator'));
        SEOMeta::addKeyword([
            'BMI calculator',
            'free BMI calculator',
            'body mass index calculator',
            'calculate BMI online',
            'accurate BMI calculations',
            'BMI calculator for health',
            'online BMI calculator',
        ]);
        $this->seo()->setDescription('Use our free BMI calculator to quickly and accurately compute your Body Mass Index. Ideal for individuals looking to manage their health, this tool simplifies your BMI calculations, ensuring you stay informed about your health status. Enter your height and weight to get instant results.');
        return view('bulk-tools::bmi-calculator.index');
    }

    
    /**
     * "Password Strength Checker" page.
     * @return \Illuminate\View\View The view for the Password Strength Checker page.
     * @method GET /free/password-strength-check
     */
    public function PasswordStrengthCheckPage()
    {
        $this->seo()->setTitle('Free Password Strength Checker: Test Your Password Strength');
        $this->seo()->setCanonical(url('/free/password-strength-check'));
        SEOMeta::addKeyword([
            'password strength checker',
            'free password strength checker',
            'password strength test',
            'password strength meter',
            'password strength tool',
            'password strength calculator',
            'password strength check online',
        ]);
        $this->seo()->setDescription('Use our free password strength checker to test the strength of your password. Our tool evaluates your password based on its complexity, length, and uniqueness, providing you with a comprehensive analysis of your password strength. Test your password now to ensure it is secure and reliable.');
        return view('bulk-tools::password-strength-check.index');
    }

    /**
     * "Timezone Converter" page.
     * @return \Illuminate\View\View The view for the Timezone Converter page.
     * @method GET /free/timezone-converter
     */
    public function TimeZoneConverterPage(){
        $this->seo()->setTitle('Free Timezone Converter: Convert Timezones Online');
        $this->seo()->setCanonical(url('/free/timezone-converter'));
        SEOMeta::addKeyword([
            'timezone converter',
            'free timezone converter',
            'time zone converter',
            'convert time zones online',
            'world time zone converter',
            'time zone calculator',
            'time zone conversion tool',
        ]);
        $this->seo()->setDescription('Use our free timezone converter to convert time zones online. Our tool simplifies the process of converting time zones, allowing you to quickly determine the time difference between two locations. Enter the time and date for each location to get instant results.');
        return view('bulk-tools::timezone-converter.index');
    }
}
