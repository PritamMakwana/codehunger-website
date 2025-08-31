<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "AI Tweet Generator",
        "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
        "https://" : "http://".$_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
        "description": "Generate creative and engaging tweets instantly with our free AI Tweet Generator. Perfect for social media managers, marketers, and individuals looking to boost their Twitter presence and streamline their post generation process.",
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
                "name": "Is the AI Tweet Generator free to use?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, our AI Tweet Generator is completely free to use. You can generate as many tweets as you need for your post generation without any cost."
                }
              },
              {
                "@type": "Question",
                "name": "Do I need to create an account to use the AI Tweet Generator for post generation?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "No, there is no need to sign up or create an account. You can generate tweets instantly without any registration, making your post generation seamless."
                }
              },
              {
                "@type": "Question",
                "name": "What information do I need to provide for post generation?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "You need to provide your tweet topic or idea, and optionally keywords or hashtags to generate a tailored tweet for effective post generation."
                }
              },
              {
                "@type": "Question",
                "name": "Can I edit the generated tweet for my post generation needs?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, you can edit and customize the generated tweet to better fit your needs before posting, giving you full control over your post generation."
                }
              },
              {
                "@type": "Question",
                "name": "Is the tweet generated unique for post generation?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Our AI Tweet Generator creates unique tweets based on the information you provide, ensuring each tweet is personalized for your post generation efforts."
                }
              }
            ]
          }
        ]
      }
</script>
