<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "Hex to RGB Converter",
  "url": "{{ url('/free/hex-to-rgb-free-convertor') }}",
  "description": "Convert HEX to RGB color codes easily and for free using our online tool. Perfect for web designers, developers, and creatives.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{{ url('/free/hex-to-rgb-free-convertor') }}?q={search_term_string}",
    "query-input": "required name=search_term_string"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Code Hunger",
    "url": "{{ url('/') }}",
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
        "name": "What is a HEX color code?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "A HEX color code is a six-digit combination of numbers and letters used to represent colors in web design."
        }
      },
      {
        "@type": "Question",
        "name": "What is an RGB color code?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "RGB color codes represent the red, green, and blue values of a color in the format rgb(255, 0, 0)."
        }
      },
      {
        "@type": "Question",
        "name": "Can I convert RGB to HEX with this tool?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, the tool also supports RGB to HEX conversion."
        }
      },
      {
        "@type": "Question",
        "name": "Is the Hex to RGB Converter free?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, it is completely free and does not require registration."
        }
      }
    ]
  }
}
</script>
