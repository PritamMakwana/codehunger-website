<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Online Color Contrast Checker",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/free/check-color-contrast-free'; ?>",
  "description": "Test color combinations for WCAG 2.1 compliance with our free contrast checker tool. Ensure accessible designs for all users.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST']; ?>/free/check-color-contrast-free?q={search_term_string}",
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
          "name": "What is the minimum contrast ratio for WCAG compliance?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "WCAG 2.1 AA requires at least 4.5:1 for normal text and 3:1 for large text (18pt+). AAA requires 7:1 for normal text and 4.5:1 for large text."
          }
        },
        {
          "@type": "Question",
          "name": "Does this tool check color blindness accessibility?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "While we don't simulate color blindness views, our contrast calculations ensure sufficient luminance difference which is crucial for all users including those with color vision deficiencies."
          }
        },
        {
          "@type": "Question",
          "name": "Can I check contrast for UI elements like buttons?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our tool works for any interface elements that require sufficient contrast against their background, including buttons, form controls, and icons."
          }
        },
        {
          "@type": "Question",
          "name": "What color formats does the contrast checker support?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We support all major web color formats including HEX (#FFFFFF), RGB (rgb(255,255,255)), and HSL (hsl(0,100%,100%))."
          }
        },
        {
          "@type": "Question",
          "name": "Is this tool suitable for ADA compliance checking?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, meeting WCAG 2.1 contrast ratios helps comply with ADA digital accessibility requirements for text readability."
          }
        },
        {
          "@type": "Question",
          "name": "Is the contrast checker completely free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our contrast checker is 100% free with no limitations, registration requirements, or hidden costs."
          }
        }
      ]
    }
  ]
}
</script>
