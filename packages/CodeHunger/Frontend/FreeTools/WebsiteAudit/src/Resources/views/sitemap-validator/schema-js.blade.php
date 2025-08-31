<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Sitemap Validator Tool",
  "url": "{{ url()->current() }}",
  "description": "Validate your website’s sitemap for broken links, errors, and SEO best practices with our free Sitemap Validator Tool.",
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
        "name": "What is a Sitemap Validator Tool?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It’s a tool that checks your XML sitemap for errors, broken links, and compliance with search engine standards."
        }
      },
      {
        "@type": "Question",
        "name": "What types of sitemaps are supported?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "The tool supports standard XML sitemaps, sitemap index files, and dynamic sitemaps from a URL."
        }
      },
      {
        "@type": "Question",
        "name": "How does this help SEO?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "A valid sitemap helps search engines efficiently crawl and index your pages, improving visibility and rankings."
        }
      },
      {
        "@type": "Question",
        "name": "Can I check for broken links in the sitemap?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, it detects broken, redirected, or error-prone links in your sitemap."
        }
      },
      {
        "@type": "Question",
        "name": "Is the tool free?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, it’s completely free with no registration or download needed."
        }
      }
    ]
  }
}
</script>
