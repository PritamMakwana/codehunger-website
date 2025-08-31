<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Image Resizer Online",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
  "description": "Resize your images online for free! Easily adjust the width and height of your photos for social media, websites, or printing. No software installation required.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST']; ?>",
    "query-input": "required name=search_term_string"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Code Hunger",
    "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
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
          "name": "Is the Image Resizer tool free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our Image Resizer tool is completely free with no hidden charges or limitations."
          }
        },
        {
          "@type": "Question",
          "name": "What image formats can I resize?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our Image Resizer supports a wide range of image formats including JPG, PNG, GIF, and more."
          }
        },
        {
          "@type": "Question",
          "name": "Is there a limit to the image size I can resize?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "While there isn't a strict limit, very large images might take longer to process. We recommend keeping files under a reasonable size for optimal performance."
          }
        },
        {
          "@type": "Question",
          "name": "Can I resize by percentage or specific dimensions?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our tool allows you to resize images by specifying either a percentage or exact width and height in pixels."
          }
        },
        {
          "@type": "Question",
          "name": "Will resizing affect the quality of my image?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Resizing an image larger than its original size can sometimes lead to a loss of quality or pixelation. Reducing the size generally maintains better quality."
          }
        },
        {
          "@type": "Question",
          "name": "Are my uploaded images stored on your servers?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No, all image processing happens in your browser. We never store or access your uploaded files."
          }
        }
      ]
    }
  ]
}
</script>
