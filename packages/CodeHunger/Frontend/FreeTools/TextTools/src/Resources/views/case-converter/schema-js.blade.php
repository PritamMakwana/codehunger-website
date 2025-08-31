<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Case Converter Tool",
  "url": "{{ url()->current() }}",
  "description": "Free online Case Converter Tool to change your text to uppercase, lowercase, sentence case, title case, or capitalized case instantly.",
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
        "name": "What is a Case Converter Tool?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It’s an online tool that allows you to convert text to various cases like uppercase, lowercase, title case, and sentence case."
        }
      },
      {
        "@type": "Question",
        "name": "Is this tool free to use?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, it's completely free and requires no registration or installation."
        }
      },
      {
        "@type": "Question",
        "name": "What text formats are supported?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "You can paste plain text from any source including documents, emails, or web pages."
        }
      },
      {
        "@type": "Question",
        "name": "Does it support mobile devices?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, the tool is fully responsive and works on phones, tablets, and desktops."
        }
      },
      {
        "@type": "Question",
        "name": "Are my texts stored?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "No, this tool does not store or track any user input. Everything happens on your device."
        }
      }
    ]
  }
}
</script>
