<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Online Image Compressor",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
  "description": "Compress your images online for free! Easily reduce the file size of JPG, PNG, GIF, and WebP images to optimize your website's loading speed and save storage space. No software installation required.",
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
          "name": "Is the Image Compressor tool free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our Image Compressor tool is completely free with no hidden charges or limitations."
          }
        },
        {
          "@type": "Question",
          "name": "What image formats can I compress?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our Image Compressor supports a wide range of input formats like JPG, PNG, GIF, and WebP to help you reduce their file size."
          }
        },
        {
          "@type": "Question",
          "name": "Is there a limit to the image size I can compress?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "While there isn't a strict limit, very large images might take longer to process. We recommend keeping files under a reasonable size for optimal performance (e.g., up to 20MB)."
          }
        },
        {
          "@type": "Question",
          "name": "Will compressing images affect the quality of my image?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our tool uses advanced algorithms to compress images with minimal to no noticeable quality loss, making it ideal for web optimization."
          }
        },
        {
          "@type": "Question",
          "name": "Are my uploaded images stored on your servers?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No, all image processing happens in your browser. We never store or access your uploaded files, ensuring your privacy."
          }
        },
        {
          "@type": "Question",
          "name": "Why should I compress my images?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Compressing images leads to significantly smaller file sizes, resulting in faster website loading times, improved user experience, better SEO, and reduced storage consumption."
          }
        }
      ]
    }
  ]
}
</script>
