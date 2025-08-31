<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
class HireUsController extends Controller
{
    use SEOToolsTrait;
    public function laravelDeveloper()
    {
        $this->seo()->setTitle('Hire Laravel Developer | Top-Rated Freelance Laravel Developers');
        $this->seo()->setCanonical(url('/hire/laravel-developer'));
        \SEOMeta::addKeyword(['Laravel developer, PHP developer with Laravel, Laravel programmer, PHP Laravel specialist, Laravel framework developer, Full-stack Laravel developer, Back-end developer with Laravel, Laravel web developer, Laravel software engineer, Laravel application developer, Laravel expert, PHP/Laravel developer, Laravel PHP developer, Laravel project developer, Laravel codeigniter developer, Laravel API developer, Laravel CMS developer, Laravel e-commerce developer, Laravel MVC developer, Laravel package developer, Laravel artisan developer, Laravel frontend developer, Laravel database developer, Laravel RESTful API developer, Laravel customization developer, Laravel performance optimization developer, Laravel unit testing developer, Laravel migration developer, Laravel security developer, Laravel theme developer']);
        $this->seo()->setDescription('Hire a top-rated Laravel developer for your next project. We have a team of experienced Laravel developers who can help you build high-quality, scalable web applications.');

        return view('pages.hire-us.laravel-developer.index');
    }

    public function vuejsDeveloper()
    {
        $this->seo()->setTitle('Hire Vue.js Developer | Top-Rated Freelance Vue.js Developers');
        $this->seo()->setCanonical(url('/hire/vue-js-developer'));
        \SEOMeta::addKeyword(['Vue.js developer, Vue.js front-end developer, Front-end developer with Vue.js, Vue.js web developer, Vue.js JavaScript developer, Vue.js specialist, Vue.js framework developer, Full-stack developer with Vue.js, Vue.js software engineer, Vue.js application developer, Vue.js expert, Vue.js programmer, Front-end engineer with Vue.js, Vue.js component developer, Vue.js UI developer, Vue.js front-end architect, Vue.js frontend wizard, Vue.js SPA developer, Vue.js web application developer, Vue.js single-page application developer']);
        $this->seo()->setDescription('Hire experienced and qualified Vue.js developers for your next project. We offer a variety of hiring options to fit your needs and budget');

        return view('pages.hire-us.vue-js-developer.index');
    }

    public function reactnativeDeveloper()
    {
        $this->seo()->setTitle('Hire React Native Developer | Top-Rated Freelance React Native Developers');
        $this->seo()->setCanonical(url('/hire/react-native-developer'));
        \SEOMeta::addKeyword(['React Native developer, Mobile app developer with React Native, React Native mobile app developer, React Native app developer, React Native specialist, React Native front-end developer, React Native framework developer, Cross-platform app developer, Mobile application developer with React Native, React Native software engineer, React Native expert, React Native programmer, Front-end developer with React Native, React Native UI developer, React Native mobile developer, React Native mobile application developer, React Native Android developer, React Native iOS developer, Hybrid app developer with React Native, React Native component developer, React Native navigation developer, React Native Redux developer, React Native API developer, React Native app design developer, React Native app performance developer']);
        $this->seo()->setDescription('Need to hire a React Native developer? Look no further! We have a team of top talent who are ready to help you build your next mobile app. Contact us today for a free consultation');

        return view('pages.hire-us.react-native-developer.index');
    }

    public function androidDeveloper()
    {
        $this->seo()->setTitle('Hire Android Developer | Top-Rated Freelance Android Developers');
        $this->seo()->setCanonical(url('/hire/android-developer'));
        \SEOMeta::addKeyword(['Android developer, Mobile app developer (Android), Android application developer, Java developer (Android), Kotlin developer (Android), Android software engineer, Android app programmer, Android app specialist, Android app coder, Android API developer, Android UI/UX developer, Android mobile developer, Android platform developer, Android studio developer, Android SDK developer, Android app designer, Android app tester, Android app architect, Android app consultant, Android app integrator, Android game developer, Android front-end developer, Android back-end developer, Android app troubleshooter, Android app optimizer, Android app security expert, Android app performance analyst, Android app customization specialist, Android app localization expert, Android app maintenance developer']);
        $this->seo()->setDescription('Looking to hire an Android developer in Vancouver? Find the top-rated companies and consultants here.');

        return view('pages.hire-us.android-developer.index');
    }

    public function flutterDeveloper()
    {
        $this->seo()->setTitle('Hire Flutter Developer | Top-Rated Freelance Flutter Developers');
        $this->seo()->setCanonical(url('/hire/flutter-developer'));
        \SEOMeta::addKeyword(['Flutter developer, Mobile app developer (Flutter), Flutter app developer, Dart developer (Flutter), Flutter software engineer, Flutter app programmer, Cross-platform app developer (Flutter), Flutter framework developer, Flutter UI/UX developer, Dart and Flutter developer, Flutter mobile app developer, Flutter front-end developer, Flutter back-end developer, Flutter app designer, Flutter app tester, Flutter app architect, Flutter app consultant, Flutter app integrator, Flutter game developer, Flutter app troubleshooter, Flutter app optimizer, Flutter app security expert, Flutter app performance analyst, Flutter app customization specialist, Flutter app localization expert, Flutter app maintenance developer, Flutter widget developer, Flutter plugin developer, Flutter app deployment specialist, Flutter developer with Firebase expertise.']);
        $this->seo()->setDescription('Hire the best Flutter developers for your mobile app project. We have a pool of top talent with years of experience and affordable rates. Contact us today for a free consultation');

        return view('pages.hire-us.flutter-developer.index');
    }

    public function digitalmarketerDeveloper()
    {
        $this->seo()->setTitle('Unlock Excellence at the Best Price: Web and Mobile App Development Solution');
        $this->seo()->setCanonical(url('/hire/digital-marketer'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Check our prices for Web and Mobile app development, Digital Marketing, custom website developemnt');

        return view('pages.hire-us.flutter-developer.index');
    }

    public function hireFullstackDeveloper()
    {
        $this->seo()->setTitle('Hire Full Stack Developer | Top-Rated Full Stack Developer');
        $this->seo()->setCanonical(url('/hire/fullstack-developer'));
        \SEOMeta::addKeyword(['Full-stack developer, Full-stack software engineer, Full-stack web developer, Full-stack programmer, Full-stack specialist, Full-stack engineer, Full-stack application developer, MEAN stack developer, MERN stack developer, LAMP stack developer, Ruby on Rails full-stack developer, Full-stack Java developer, Full-stack PHP developer, Full-stack .NET developer, Full-stack JavaScript developer, Full-stack Python developer, Full-stack Django developer, Full-stack Ruby developer, Full-stack Angular developer, Full-stack React developer, Full-stack Vue.js developer, Full-stack SQL developer, Full-stack NoSQL developer, Full-stack cloud developer, Full-stack mobile app developer, Full-stack front-end developer, Full-stack back-end developer, Full-stack web application developer, Full-stack RESTful API developer, Full-stack DevOps engineer.']);
        $this->seo()->setDescription('Looking to hire a full-stack developer? Our team of skilled full-stack programmers is ready to tackle your web development projects. Find the perfect full-stack developer for your team. Contact us today');

        return view('pages.hire-us.fullstack-developer.index');
    }

    public function hirePhpDeveloper()
    {
        $this->seo()->setTitle('Hire PHP Developer | Top-Rated Freelance PHP Developer');
        $this->seo()->setCanonical(url('/hire/php-developer'));
        \SEOMeta::addKeyword(['PHP developer, Web developer (PHP), PHP programmer, PHP software engineer, PHP specialist, Back-end developer (PHP), Full-stack developer (PHP), Laravel developer, Symfony developer, CodeIgniter developer, WordPress developer, Drupal developer, Magento developer, Joomla developer, PHP MySQL developer, PHP API developer, PHP front-end developer, PHP backend developer, PHP web application developer, PHP CMS developer, PHP e-commerce developer, PHP framework developer, PHP database developer, PHP RESTful API developer, PHP unit testing developer, PHP performance optimization developer, PHP security developer, PHP theme developer, PHP customization developer, PHP maintenance developer.']);
        $this->seo()->setDescription('Looking to hire a PHP developer? Our experienced PHP programmers are ready to bring your web development projects to life. Contact us to find the perfect PHP developer for your team');

        return view('pages.hire-us.php-developer.index');
    }
}
