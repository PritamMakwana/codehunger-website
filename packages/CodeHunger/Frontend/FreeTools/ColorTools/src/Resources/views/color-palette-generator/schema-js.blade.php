<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Online Color Palette Generator",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/free/generate-color-palettes-free'; ?>",
  "description": "Generate beautiful color palettes with our free online tool. Perfect for designers, artists, and developers.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST']; ?>/free/generate-color-palettes-free?q={search_term_string}",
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
          "name": "Is the Color Palette Generator free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our Color Palette Generator is completely free with no hidden charges or limitations."
          }
        },
        {
          "@type": "Question",
          "name": "What types of color schemes can I create?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "You can create complementary, analogous, triadic, tetradic, monochromatic, and custom color schemes with any number of colors."
          }
        },
        {
          "@type": "Question",
          "name": "Can I generate palettes from images?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, you can upload images and our tool will extract dominant colors to create harmonious palettes."
          }
        },
        {
          "@type": "Question",
          "name": "What color formats are supported?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We support HEX, RGB, HSL, and CMYK color formats for maximum compatibility with design software and web development."
          }
        },
        {
          "@type": "Question",
          "name": "Does the tool check color accessibility?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, we provide WCAG accessibility ratings for text contrast to help you create accessible designs."
          }
        },
        {
          "@type": "Question",
          "name": "Can I export palettes to design software?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, you can export color palettes in formats compatible with Adobe Photoshop, Illustrator, Sketch, and other design tools."
          }
        }
      ]
    }
  ]
}
</script>
