<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Text Reverser Tool",
  "url": "{{ url()->current() }}",
  "description": "Free online tool to reverse text by characters or words. Flip your input backwards instantly without saving or uploading.",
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
        "name": "What does the Text Reverser Tool do?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "It instantly flips your input text in reverse order, either by characters or by words."
        }
      },
      {
        "@type": "Question",
        "name": "Can I reverse text word-by-word instead of character-by-character?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, you can choose between reversing by characters or by words using the toggle option."
        }
      },
      {
        "@type": "Question",
        "name": "Is the tool secure? Does it save my input?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "No data is stored. All text processing happens directly in your browser."
        }
      },
      {
        "@type": "Question",
        "name": "Can I use it on mobile or tablets?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Absolutely. The tool is fully responsive and works on all modern devices and browsers."
        }
      },
      {
        "@type": "Question",
        "name": "What are common use cases for this tool?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "People use it for encoding messages, puzzle games, generating mirrored text, and fun social media posts."
        }
      }
    ]
  }
}
</script>
