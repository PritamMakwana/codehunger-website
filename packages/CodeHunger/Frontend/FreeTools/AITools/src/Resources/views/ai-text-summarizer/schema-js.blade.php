<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "AI Text Summarizer",
        "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
        "https://" : "http://".$_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
        "description": "Summarize your text effortlessly with our free AI Text Summarizer tool. Generate concise summaries for articles, essays, or any text in seconds. Perfect for students, professionals, and content creators!",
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
                "name": "Is the AI Text Summarizer free to use?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, our AI Text Summarizer is completely free to use. You can summarize as much text as you need without any cost."
                }
              },
              {
                "@type": "Question",
                "name": "Do I need to create an account to use the AI Text Summarizer?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "No, there is no need to sign up or create an account. You can summarize text instantly without any registration."
                }
              },
              {
                "@type": "Question",
                "name": "What types of text can I summarize?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "You can summarize articles, essays, reports, or any other type of text content with our AI Text Summarizer."
                }
              },
              {
                "@type": "Question",
                "name": "How accurate are the summaries generated?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Our AI Text Summarizer uses advanced algorithms to generate accurate and concise summaries, but the quality may vary depending on the complexity of the input text."
                }
              },
              {
                "@type": "Question",
                "name": "Can I customize the length of the summary?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes, you can customize the length of the summary to suit your needs, whether you want a brief overview or a more detailed summary."
                }
              }
            ]
          }
        ]
      }
</script>
