<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Digital Marketing Cost Estimator",
        "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
        "https://" : "http://".$_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
        "description": "Estimate the cost of your digital marketing campaigns with our free Digital Marketing Cost Estimator. Perfect for businesses, freelancers, and individuals looking to plan their marketing budget effectively.",
        "potentialAction": {
          "@type": "SearchAction",
          "target": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
          "https://" : "http://".$_SERVER['HTTP_HOST']; ?>",
          "query-input": "required name=search_term_string"
        },
        "publisher": {
          "@type": "Organization",
          "name": "Code Hunger",
          "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
          "https://" : "http://".$_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>",
          "logo": {
            "@type": "ImageObject",
            "url": "<?php echo (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ?
            "https://" : "http://".$_SERVER['HTTP_HOST']."/assets/image/logo.png"; ?>",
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
                "name": "Does this estimate include both strategy and execution?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. It includes planning, content creation, media buying (ad spend), reporting, and campaign execution across selected channels."
                }
              },
              {
                "@type": "Question",
                "name": "Can I get different estimates for short-term vs long-term campaigns?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. You can select campaign duration (from 1 to 12+ months) to see how costs scale over time."
                }
              },
              {
                "@type": "Question",
                "name": "How accurate is the estimate compared to working with an agency?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "The tool uses real-world pricing data from 1,000+ campaigns and aligns closely with industry averages. Actual costs may vary by vendor, market, or creative scope."
                }
              },
              {
                "@type": "Question",
                "name": "Can I compare performance-focused vs branding-focused campaigns?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. The estimator lets you set campaign goals (e.g., conversions vs awareness), which adjusts budget allocations across channels."
                }
              },
              {
                "@type": "Question",
                "name": "Does it consider tools or subscriptions (like SEMrush or email platforms)?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. You can include marketing tech tools, analytics platforms, and automation software in the estimate, either bundled or separately."
                }
              },
              {
                "@type": "Question",
                "name": "Is there a downloadable version of the marketing plan?",
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. You’ll get a downloadable cost summary with selected channels, goals, budget allocation, and projected ROI drivers — ideal for client meetings or internal alignment."
                }
              }
            ]
          }
        ]
    }
</script>
