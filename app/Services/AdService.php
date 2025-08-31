<?php

namespace App\Services;

class AdService
{
    protected $enabled;
    protected $clientId;
    protected $slots;

    public function __construct()
    {
        $this->enabled = config('ads.google_ads.enabled');
        $this->clientId = config('ads.google_ads.client_id');
        $this->slots = config('ads.google_ads.slots');
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function display(string $slotName): string
    {
        if (!$this->enabled) {
            return '';
        }

        if (!isset($this->slots[$slotName])) {
            throw new \InvalidArgumentException("Ad slot {$slotName} not configured");
        }

        $slot = $this->slots[$slotName];

        if (app()->environment('local')) {
            return view('components.ads.placeholder', [
                'slot' => $slotName,
                'width' => $slot['width'],
                'height' => $slot['height']
            ])->render();
        }

        return view('components.ads.google', [
            'clientId' => $this->clientId,
            'slotId' => $slot['id'],
            'width' => $slot['width'],
            'height' => $slot['height']
        ])->render();
    }

    // blog content ad injection
    /**
     * Inject ads into blog content at specified frequency.
     *
     * @param string $content The blog content.
     * @param int $adFrequency The frequency of ad insertion (default is 10).
     * @return string The modified content with ads injected.
     */
    public function injectAdsInContent($content, $adFrequency = 10)
    {
        if (!$this->isEnabled()) {
            return $content;
        }

        // Split content into paragraphs
        $paragraphs = preg_split('/(<\/p>)/i', $content, -1, PREG_SPLIT_DELIM_CAPTURE);

        $newContent = '';
        $paragraphCount = count($paragraphs);

        for ($i = 0; $i < $paragraphCount; $i++) {
            $newContent .= $paragraphs[$i];

            // Insert ad after every $adFrequency paragraphs
            if ($i > 0 && $i % $adFrequency === 0 && isset($paragraphs[$i + 1])) {
                $newContent .= $this->getContentAdHtml();
            }
        }

        return $newContent;
    }

    /**
     * Get the HTML for the in-content ad.
     *
     * @return string The HTML for the in-content ad.
     */
    protected function getContentAdHtml()
    {
        return '<div class="in-content-ad my-4">'
            . $this->display('default_ads')
            . '</div>';
    }
    // blog content ad injection


    // Uncomment this method if you want to control ad display logic
    /*
     * Determines if ads should be displayed based on various conditions.
     *
     * @return bool
     */
    // public function shouldDisplayAds(): bool
    // {
    //     if (!$this->enabled) {
    //         return false;
    //     }

    //     // Don't show ads for admin users
    //     if (auth()->check() && auth()->user()->is_admin) {
    //         return false;
    //     }

    //     // Don't show ads on certain routes
    //     if (request()->is('admin/*') || request()->is('account/*')) {
    //         return false;
    //     }

    //     return true;
    // }
}
