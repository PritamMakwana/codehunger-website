<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Mobile Friendly Test Tool",
  "url": "{{ url()->current() }}",
  "description": "Check if your website is responsive and mobile-optimized with our free Mobile Friendly Test Tool. Identify layout, font, and usability issues on mobile devices.",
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
      "name": "What is a Meta Tag Analyzer Tool?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "It's a tool that scans your website’s HTML meta tags and provides insights on how to improve them for better SEO and search engine visibility."
      }
    },
    {
      "@type": "Question",
      "name": "Which meta tags does this tool analyze?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "It checks the meta title, description, keywords, Open Graph tags, Twitter card data, and robots directives."
      }
    },
    {
      "@type": "Question",
      "name": "How does this help my website SEO?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Properly optimized meta tags improve click-through rates, boost ranking signals, and help search engines understand your content better."
      }
    },
    {
      "@type": "Question",
      "name": "Can this tool detect missing or duplicate tags?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes, it highlights missing, empty, or duplicate meta tags that could negatively affect your site’s SEO."
      }
    },
    {
      "@type": "Question",
      "name": "Is this tool free to use?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely! The Meta Tag Analyzer Tool is 100% free and requires no login or subscription."
      }
    }
    ]
  }
}
</script>
