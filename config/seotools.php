<?php
/**
 * @see https://github.com/artesaos/seotools
 */

 use Illuminate\Support\Facades\URL;
return [
    'meta' => [
        /*
         * The default configurations to be used by the meta generator.
         */
        'defaults'       => [
            'title'        => "CodeHunger Pvt. Ltd.", // set false to total remove
            'titleBefore'  => false, // Put defaults.title before page title, like 'It's Over 9000! - Dashboard'
            'description'  => 'CodeHunger is Software development company in patna bihar, we develop maintain applications, frameworks or other software components for businesses or consumers.we create static and dynamic website.we create android application, native app creation','We have already develop the website for usa, uk, and south africa',
            'separator'    => ' - ',
            'keywords'     => [''],
            'canonical'    => '', // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'robots'       => false, // Set to 'all', 'none' or any combination of index/noindex and follow/nofollow
        ],
        /*
         * Webmaster tags are always added.
         */
        'webmaster_tags' => [
            // 'google'    => 'https://www.google.com',
            // 'bing'      => 'https://www.bing.com/',
            // 'alexa'     => 'https://www.alexa.com/',
            // 'pinterest' => 'https://in.pinterest.com/',
            // 'yandex'    => 'https://yandex.com/',
        ],

        'add_notranslate_class' => false,
    ],

    'opengraph' => [
        /*
         * The default configurations to be used by the opengraph generator.
         */
        'defaults' => [
            'title'       => "CodeHunger Pvt. Ltd.", // set false to total remove
            'description' => 'CodeHunger is Software development company based in Patna Bihar, we develop maintain applications, frameworks or other software components for businesses or consumers.we create dynamic and static website.', // set false to total remove
            'url'         => 'https://www.codehunger.in', // Set null for using Url::current(), set false to total remove
            'type'        => 'website',
            'site_name'   => 'CodeHunger Pvt. Ltd.',
            'images'      => ['https://codehunger.in/assets/image/og-image/poster-1.png'],
            'locale'      => 'en_US',
        ],
    ],
    'twitter' => [
        /*
         * The default values to be used by the twitter cards generator.
         */
        'defaults' => [
            //'card'        => 'summary',
            //'site'        => '@LuizVinicius73',
        ],
    ],
    'json-ld' => [
        /*
         * The default configurations to be used by the json-ld generator.
         */
        'defaults' => [
            'title'       => false, // set false to total remove
            'description' => false, // set false to total remove
            'url'         => false, // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'type'        => 'WebPage',
            'images'      => [],
        ],
    ],
];
