<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Page Speed Tester Tool",
  "url": "{{ url()->current() }}",
  "description": "Analyze your website's load time and performance using our free Page Speed Tester. Get insights into Core Web Vitals, load speed, and optimizations.",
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
        "name": "What does this Page Speed Tester do?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It measures your webpage’s loading time and gives performance insights including Core Web Vitals and suggestions to improve speed."
        }
      },
      {
        "@type": "Question",
        "name": "What are Core Web Vitals?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Core Web Vitals are Google’s performance metrics for user experience, including Largest Contentful Paint (LCP), First Input Delay (FID), and Cumulative Layout Shift (CLS)."
        }
      },
      {
        "@type": "Question",
        "name": "Can I test mobile and desktop speeds separately?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, our tool supports both mobile and desktop performance testing modes."
        }
      },
      {
        "@type": "Question",
        "name": "Is the Page Speed Tester free?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, it is 100% free to use, and you don’t need to sign up or pay for results."
        }
      }
    ]
  }
}
</script>
