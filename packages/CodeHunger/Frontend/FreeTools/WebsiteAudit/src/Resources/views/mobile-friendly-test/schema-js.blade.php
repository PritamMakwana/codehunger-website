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
        "name": "What does this Mobile Friendly Test Tool do?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It checks your website for mobile responsiveness issues such as scaling, font size, tap target spacing, and horizontal scrolling."
        }
      },
      {
        "@type": "Question",
        "name": "Why is mobile responsiveness important?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Mobile responsiveness ensures your site is user-friendly on all devices, improves SEO rankings, and lowers bounce rates."
        }
      },
      {
        "@type": "Question",
        "name": "Can I preview how my site looks on different devices?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, the tool offers a live mobile preview to simulate how your site looks on popular devices."
        }
      },
      {
        "@type": "Question",
        "name": "Do I need to register to use this tool?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "No, the Mobile Friendly Test Tool is completely free and requires no registration or login."
        }
      },
      {
        "@type": "Question",
        "name": "What kind of issues can this tool detect?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It can detect layout shifts, unreadable fonts, overlapping content, tap target spacing issues, and missing viewport settings."
        }
      }
    ]
  }
}
</script>
