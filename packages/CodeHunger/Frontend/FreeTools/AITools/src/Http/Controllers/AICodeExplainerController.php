<?php

namespace CodeHunger\Frontend\FreeTools\AITools\Http\Controllers;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Traits\SEOTools as SEOToolsTrait;

class AICodeExplainerController extends Controller
{
    use SEOToolsTrait;

    /**
     * Display the AI Code Explainer tool page.
     *
     * @method GET /free/ai-code-explainer
     * @param void
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $this->seo()->setTitle('Python Explainer – Instantly Understand Python Code');
        $this->seo()->setCanonical(url('/free/ai-code-explainer'));
        SEOMeta::addKeyword([
            'Python explainer',
            'explain Python code with AI',
            'Python code understanding tool',
            'AI Python assistant',
            'Python code explanations',
            'understand Python script',
        ]);
        $this->seo()->setDescription('Easily understand and explain Python code snippets with our AI Python Explainer. Perfect for Python developers, students, and anyone learning Python programming.');
        // https://aistudio.google.com/apikey using create api
        $key = env('GEMINI_API_KEY');
        return view('ai-tools::ai-code-explainer.index', compact('key'));
    }
}
