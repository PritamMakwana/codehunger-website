<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Free QR Code Generator",
        "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
        "https://" : "http://".$_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
        "description": "Create and customize your own QR codes instantly with our free online QR code generator. No signup required—design your QR code with ease and download in seconds. Perfect for personal and business use!",
        "potentialAction": {
          "@type": "SearchAction",
          "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
          "https://" : "http://".$_SERVER['HTTP_HOST']; ?>",
          "query-input": "required name=search_term_string"
        },
        "publisher": {
          "@type": "Organization",
          "name": "Code Hunger",
          "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
          "https://" : "http://".$_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
          "logo": {
            "@type": "ImageObject",
            "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
            "https://" : "http://".$_SERVER['HTTP_HOST']."/assets/image/logo.png"; ?>",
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
                "name": "Is it free to generate a QR code using this tool?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, our QR code generator is completely free to use. You can create and download as many QR codes as you need without any cost."
                }
              },
              {
                "@type": "Question",
                "name": "Do I need to create an account to use the QR code generator?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "No, there is no need to sign up or create an account. You can generate QR codes instantly without any registration."
                }
              },
              {
                "@type": "Question",
                "name": "Can I customize the design of my QR code?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, you can customize your QR code by choosing different colors, shapes, and adding logos or text to match your branding or personal style."
                }
              },
              {
                "@type": "Question",
                "name": "What file formats are available for download?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "You can download your QR code in various formats including PNG, SVG, and PDF, ensuring compatibility with different needs and applications."
                }
              },
              {
                "@type": "Question",
                "name": "Are the QR codes generated here permanent?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, the QR codes you generate are static and permanent, meaning they will always direct to the content you linked, without any expiration."
                }
              }
            ]
          }
        ]
      }
</script>
