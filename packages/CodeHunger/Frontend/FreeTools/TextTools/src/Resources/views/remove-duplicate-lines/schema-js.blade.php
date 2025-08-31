<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Remove Duplicate Lines Tool",
  "url": "{{ url()->current() }}",
  "description": "Free online tool to remove duplicate lines from text, sort alphabetically, and trim whitespace. Clean and deduplicate your content instantly.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{{ url('/') }}?q={search_term_string}",
    "query-input": "required name=search_term_string"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Code Hunger",
    "url": "{{ url()->current() }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('assets/image/logo.png') }}",
      "width": 200,
      "height": 60
    }
  },
  "mainEntity": {
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "What does the Remove Duplicate Lines Tool do?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It automatically deletes repeated lines from your text, leaving only the first occurrence of each unique line."
        }
      },
      {
        "@type": "Question",
        "name": "Can I also sort the lines alphabetically?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, using the 'Remove & Sort' option, you can deduplicate and sort lines alphabetically in one click."
        }
      },
      {
        "@type": "Question",
        "name": "What does the 'Trim Whitespace' feature do?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It removes any extra spaces from the beginning and end of each line without altering the text itself."
        }
      },
      {
        "@type": "Question",
        "name": "Is my input text saved or uploaded?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "No, all processing happens directly in your browser. Your text is never saved or sent to any server."
        }
      },
      {
        "@type": "Question",
        "name": "Is the tool free and mobile-friendly?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, it is 100% free and fully responsive, meaning it works perfectly on desktops, tablets, and mobile devices."
        }
      }
    ]
  }
}
</script>
