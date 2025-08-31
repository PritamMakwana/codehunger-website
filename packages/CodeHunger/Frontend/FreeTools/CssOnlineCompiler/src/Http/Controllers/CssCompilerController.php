<?php

namespace CodeHunger\Frontend\FreeTools\CssOnlineCompiler\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;


class CssCompilerController extends Controller
{
    use SEOToolsTrait;
    /**
     * Display the Css online compiler page.
     *
     * @return \Illuminate\View\View
     * @method GET
     * @url /free/css-online-compiler
     */
    public function cssOnlineCompilerPage()
    {
        $this->seo()->setTitle('Free CSS Online Compiler: Run and Test Your CSS Code Instantly');
        $this->seo()->setCanonical(url('/free/css-online-compiler'));
        SEOMeta::addKeyword([
            'CSS online compiler',
            'Free CSS compiler',
            'Run CSS code online',
            'CSS IDE online',
            'Test CSS code online',
            'Online CSS editor',
            'CSS code runner',
            'Execute CSS code online',
            'Free CSS code execution',
            'CSS code testing tool',
        ]);
        $this->seo()->setDescription('Quickly run and test your CSS code with our free online CSS compiler. Perfect for developers and students, this tool allows you to execute CSS code in a fast and easy-to-use environment. Ideal for learning, testing, and debugging CSS styles.');

        return view('cssonlinecompiler::css-compiler.index');
    }
}
