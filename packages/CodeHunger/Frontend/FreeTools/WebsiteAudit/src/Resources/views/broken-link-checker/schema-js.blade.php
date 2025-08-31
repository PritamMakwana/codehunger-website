<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Broken Link Checker Tool",
  "url": "{{ url()->current() }}",
  "description": "Scan your website or specific pages for broken links using our free online Broken Link Checker tool. Fast, accurate, and SEO-friendly.",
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
        "name": "What is a broken link?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "A broken link is a hyperlink that leads to a non-existent or unreachable webpage, typically resulting in a 404 error."
        }
      },
      {
        "@type": "Question",
        "name": "How does the Broken Link Checker work?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It scans the given webpage or domain for all links and tests each one to check if the URL is reachable or returns an error like 404."
        }
      },
      {
        "@type": "Question",
        "name": "Is the Broken Link Checker tool free?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, our tool is 100% free to use without any login or subscription required."
        }
      },
      {
        "@type": "Question",
        "name": "Can I check an entire website?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, you can enter a root URL, and the tool will scan internal links recursively."
        }
      },
      {
        "@type": "Question",
        "name": "Will this affect my website's performance?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "No, the tool simply sends lightweight HTTP requests to check link statuses and doesn’t overload your server."
        }
      }
    ]
  }
}
</script>
