<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Online Color Picker",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/free/pick-colors-online-free'; ?>",
  "description": "Our free online color picker tool helps you identify, convert, and work with colors in HEX, RGB, HSL formats. Perfect for designers, developers, and artists.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST']; ?>/free/pick-colors-online-free?q={search_term_string}",
    "query-input": "required name=search_term_string"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Code Hunger",
    "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/'; ?>",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/assets/image/logo.png'; ?>",
      "width": 200,
      "height": 60
    }
  },
  "mainEntity": [
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Is the Color Picker Tool free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our online Color Picker Tool is completely free with no hidden charges or limitations."
          }
        },
        {
          "@type": "Question",
          "name": "What color formats does the tool support?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our tool supports HEX, RGB, and HSL color formats with real-time conversion between them."
          }
        },
        {
          "@type": "Question",
          "name": "Can I pick colors from images or my screen?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our tool includes an eye-dropper feature that lets you select colors from anywhere on your screen or uploaded images."
          }
        },
        {
          "@type": "Question",
          "name": "Can I save my color selections?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, you can create and save custom color palettes for future reference and projects."
          }
        },
        {
          "@type": "Question",
          "name": "Can I generate color schemes with this tool?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, you can generate complementary, monochromatic, analogous, and triadic color schemes from any base color."
          }
        },
        {
          "@type": "Question",
          "name": "Does the tool work on mobile devices?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our color picker is fully responsive and works on all devices including smartphones and tablets."
          }
        }
      ]
    }
  ]
}
</script>
