<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Online Grammar Checker",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/free/check-grammar-free-tool'; ?>",
  "description": "Check your writing for grammar, spelling, and punctuation errors online for free! Our grammar checker helps improve your text instantly. Perfect for essays, emails, and reports.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST']; ?>/free/check-grammar-free-tool?q={search_term_string}",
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
          "name": "Is the Grammar Checker tool free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our online Grammar Checker tool is completely free with no hidden charges or limitations."
          }
        },
        {
          "@type": "Question",
          "name": "What types of errors does the Grammar Checker detect?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our tool detects a wide range of errors including grammar mistakes, spelling errors, punctuation issues, and suggests improvements for style and clarity."
          }
        },
        {
          "@type": "Question",
          "name": "Is there a limit to the text length I can check?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "While there isn't a strict limit, very long texts might take longer to process. For optimal performance, consider checking them in smaller sections."
          }
        },
        {
          "@type": "Question",
          "name": "Will using this tool improve my writing quality?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, by reviewing the suggested corrections and understanding the explanations, you can significantly improve your grammar, spelling, and overall writing skills over time."
          }
        },
        {
          "@type": "Question",
          "name": "Are my pasted texts stored on your servers?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No, all text processing happens securely in your browser. We never store or access your pasted text, ensuring your privacy."
          }
        },
        {
          "@type": "Question",
          "name": "Why should I use a Grammar Checker?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Using a grammar checker helps you produce clear, error-free writing quickly. It enhances professionalism, boosts confidence in your communication, and saves time on proofreading."
          }
        }
      ]
    }
  ]
}
</script>
