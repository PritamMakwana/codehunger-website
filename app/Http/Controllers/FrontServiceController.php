<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
class FrontServiceController extends Controller
{   
    use SEOToolsTrait;

    public function websiteDevelopment()
    {   
        $this->seo()->setTitle('Top Web Design and Developemnt Company in Bihar India - CodeHunger Pvt. Ltd.');
        $this->seo()->setCanonical(url('/services/website-development'));
        \SEOMeta::addKeyword(['laravel developer', 'hire laravel developer','website development','web application', 'pwa', 'web app', 'api development','Web development', 'Web design', 'HTML (Hypertext Markup Language)', 'CSS (Cascading Style Sheets)', 'JavaScript', 'Responsive web design', 'Front-end development', 'Back-end development', 'Full-stack development', 'Web development tools', 'Website development', 'Web development frameworks', 'Mobile app development', 'Content management system (CMS)', 'E-commerce development', 'WordPress', 'PHP programming', 'Python web development', 'Ruby on Rails', 'Node.js development', 'React.js', 'AngularJS', 'Vue.js', 'Bootstrap', 'Web development tutorials', 'Web development courses', 'Web development blogs', 'Web development best practices', 'Cross-browser compatibility', 'Web development trends', 'Progressive web apps (PWAs)', 'User experience (UX) design', 'Search engine optimization (SEO)', 'Web hosting', 'Domain registration', 'Web security', 'Web accessibility', 'Web performance optimization', 'API development', 'Web development career']);
        $this->seo()->setDescription('Leading Website Development and Design Company in Bihar India offering innovative solutions for web development and design');
        return view('pages.services.website-development.index');
    }

    public function androidAppDevelopment ()
    {   
        $this->seo()->setTitle('Top Android  and IOS App Developemnt Company in Bihar India - CodeHunger Pvt. Ltd.');
        $this->seo()->setCanonical(url('/services/android-app-development'));
        \SEOMeta::addKeyword(['Android app development', 'Android app development tools', 'Android Studio', 'Java for Android', 'Kotlin for Android', 'Android app design', 'Android app architecture', 'Android app UI design', 'Mobile app development', 'Android development tutorials', 'Android app development courses', 'Android app development best practices', 'Android app development frameworks', 'Android app testing', 'Android app debugging', 'Android app publishing', 'Android app monetization', 'Android app security', 'Google Play Store optimization', 'Android app marketing', 'Android app development trends', 'Android app development libraries', 'Cross-platform app development', 'Hybrid app development', 'Native app development', 'Android app development community', 'Android app development job opportunities', 'Android app development portfolio', 'Android app development company', 'Freelance Android app development', 'Android app development challenges', 'Android app development cost', 'Android app development case studies']);
        $this->seo()->setDescription('Need a reliable Android and iOS app development company in Bihar, India? Look no further than Code Hunger  We offer a wide range of app development services, from ideation and design to development and deployment');
        return view('pages.services.android-development.index');
    }

    public function computerApplicationDevelopment()
    {   
        $this->seo()->setTitle('Top Computer Appication Developemnt Company in Bihar India - CodeHunger Pvt. Ltd.');
        $this->seo()->setCanonical(url('/services/computer-application-development'));
        \SEOMeta::addKeyword(['Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Explore top-notch computer application development services in Bihar, India. Our company specializes in creating custom software solutions to meet your business needs. Contact us for innovative and reliable software development services.');
        return view('pages.services.computer-application-development.index');
    }

    public function digitalMarketing()
    {   
        $this->seo()->setTitle('Top Digital Marketing  Company in Bihar India - CodeHunger Pvt. Ltd.');
        $this->seo()->setCanonical(url('/services/digital-marketing'));
        \SEOMeta::addKeyword(['Top Digital Marketing  Company in Bihar India,Website and Mobile App Development Company in Bihar India', 'website company in usa', 'top website and mobile app', 'computer application']);
        $this->seo()->setDescription('Discover top-notch digital marketing services in Bihar, India. Our expert team at Code Hunger specializes in innovative digital strategies to boost your online presence. Contact us for result-driven solutions.');
        return view('pages.services.digital-marketing.index');
    }
}
