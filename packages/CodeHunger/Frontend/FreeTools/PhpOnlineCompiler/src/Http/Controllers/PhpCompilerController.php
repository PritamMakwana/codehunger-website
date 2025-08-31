<?php

namespace CodeHunger\Frontend\FreeTools\PhpOnlineCompiler\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;
use Illuminate\Http\Request;


class PhpCompilerController extends Controller
{
    use SEOToolsTrait;
    /**
     * Display the PHP online compiler page.
     *
     * @return \Illuminate\View\View
     * @method GET
     * @url /free/php-online-compiler
     */
    public function phpOnlineCompilerPage()
    {
        $this->seo()->setTitle('Free PHP Online Compiler: Run and Test Your PHP Code Instantly');
        $this->seo()->setCanonical(url('/free/php-online-compiler'));
        SEOMeta::addKeyword([
            'PHP online compiler',
            'Free PHP compiler',
            'Run PHP code online',
            'PHP IDE online',
            'Test PHP code online',
            'Online PHP editor',
            'PHP code runner',
            'Execute PHP code online',
            'Free PHP code execution',
            'PHP code testing tool',
        ]);
        $this->seo()->setDescription('Quickly run and test your PHP code with our free online PHP compiler. Perfect for developers and students, this tool allows you to execute PHP code in a fast and easy-to-use environment. Ideal for learning, testing, and debugging PHP scripts.');
        return view('phponlinecompiler::php-compiler.index');
    }

    /**
     * Handle the PHP code execution and return the output.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     * @method GET
     * @url /free/php-online-compiler-data
     */
    public function phpOnlineCompilerData(Request $request)
    {
        $code = $request->input('code');

        if (strpos($code, 'phpinfo') !== false) {
            return response()->json(['output' => 'Code contains prohibited functions']);
        }

        ob_start();
        try {
            eval('?>' . $code);
            $output = ob_get_clean();
        } catch (\Throwable $e) {
            $output = 'Error: ' . $e->getMessage();
        }

        return response()->json(['output' => $output]);
    }
}
