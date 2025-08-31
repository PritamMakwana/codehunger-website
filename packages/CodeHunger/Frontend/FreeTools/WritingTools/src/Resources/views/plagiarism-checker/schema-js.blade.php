<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Online Plagiarism Checker",
  "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST'] . '/free/free-plagiarism-check-online'; ?>",
  "description": "Scan your text for plagiarism with our free online tool. Get instant similarity reports and ensure your content is 100% original before submission.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://' . $_SERVER['HTTP_HOST']; ?>/free/free-plagiarism-check-online?q={search_term_string}",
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
          "name": "Is the Plagiarism Checker Tool free to use?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our online Plagiarism Checker is completely free with no hidden charges or limitations on usage."
          }
        },
        {
          "@type": "Question",
          "name": "How does the Plagiarism Checker work?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our tool compares your text against billions of web pages and academic resources to identify matching or similar content, then generates a detailed originality report."
          }
        },
        {
          "@type": "Question",
          "name": "What percentage is considered plagiarism?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Generally, content with more than 15% similarity may be considered plagiarized, though academic institutions often require less than 10%. Always check your specific guidelines."
          }
        },
        {
          "@type": "Question",
          "name": "Are my documents stored when I check for plagiarism?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No, all text processing happens securely in your browser. We never store or access your text, ensuring complete privacy for your documents."
          }
        },
        {
          "@type": "Question",
          "name": "Why should I check my content for plagiarism?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Plagiarism checking ensures academic integrity, protects your reputation, and helps maintain originality in your work. It's essential for students, researchers, and content creators."
          }
        },
        {
          "@type": "Question",
          "name": "Can this tool detect paraphrased plagiarism?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our tool identifies both direct copying and some forms of paraphrased content, though sophisticated paraphrasing may require manual review for complete detection."
          }
        }
      ]
    }
  ]
}
</script>
