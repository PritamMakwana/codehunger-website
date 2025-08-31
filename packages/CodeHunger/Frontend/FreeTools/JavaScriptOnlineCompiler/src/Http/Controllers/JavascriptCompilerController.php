<?php

namespace CodeHunger\Frontend\FreeTools\JavaScriptOnlineCompiler\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class JavascriptCompilerController extends Controller
{
    use SEOToolsTrait;
    /**
     * Display the javascript online compiler page.
     *
     * @return \Illuminate\View\View
     * @method GET
     * @url /free/javascript-online-compiler
     */
    public function javascriptOnlineCompilerPage()
    {
        $this->seo()->setTitle('Free JavaScript Online Compiler: Run and Test Your JavaScript Code Instantly');
        $this->seo()->setCanonical(url('/free/javascript-online-compiler'));
        SEOMeta::addKeyword([
            'JavaScript online compiler',
            'Free JavaScript compiler',
            'Run JavaScript code online',
            'JavaScript IDE online',
            'Test JavaScript code online',
            'Online JavaScript editor',
            'JavaScript code runner',
            'Execute JavaScript code online',
            'Free JavaScript code execution',
            'JavaScript code testing tool',
        ]);
        $this->seo()->setDescription('Quickly run and test your JavaScript code with our free online JavaScript compiler. Perfect for developers and students, this tool allows you to execute JavaScript code in a fast and easy-to-use environment. Ideal for learning, testing, and debugging JavaScript scripts.');

        return view('javascriptonlinecompiler::javascript-compiler.index');
    }
}
