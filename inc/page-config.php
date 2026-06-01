<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return [
    'home' => [
        'title' => <<<'HTML'
Halal Smash Burgers Blackburn | Rack City Kitchen
HTML,
        'description' => <<<'HTML'
Halal smash burgers, loaded fries and parmasans in Blackburn. Â£2 delivery. 4.6â˜… Google rating (327 reviews). Order online.
HTML,
        'body_class' => <<<'HTML'
home-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( home_url( '/' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Halal Smash Burgers Blackburn | Rack City Kitchen">
<meta property="og:description" content="Halal smash burgers, loaded fries and parmasans in Blackburn. Â£2 delivery. 4.6â˜… Google rating (327 reviews). Order online.">
<meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "What is a smash burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "A smash burger is a beef patty pressed thin on a hot grill. Crispy edges, juicy centre."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is Rack City Kitchen halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. All meat is 100% halal certified. All ingredients are sourced from approved halal suppliers."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Accrington?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I collect my order?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Order online and collect from 36 Copy Nook, Blackburn."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Hungry?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Order now â€“ fresh halal burgers delivered to your door.Order Online â†’ | View Full Menu â†’"
                                              }
                       }
                   ]
}
</script>
HTML,
    ],
    'about' => [
        'title' => <<<'HTML'
About Rack City Kitchen | Premium Halal Burgers Blackburn
HTML,
        'description' => <<<'HTML'
Rack City Kitchen was built to change fast food in Blackburn. Fresh halal ingredients, bold flavours. 4.6â˜… rating.
HTML,
        'body_class' => <<<'HTML'

HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'about' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="About Rack City Kitchen | Premium Halal Burgers Blackburn">
<meta property="og:description" content="Rack City Kitchen was built to change fast food in Blackburn. Fresh halal ingredients, bold flavours. 4.6â˜… rating.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'about' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "About",
                                "item":  "<?php echo esc_url( rackcity_url( 'about' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Who owns Rack City Kitchen?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Independently owned and operated in Blackburn."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Why did you start Rack City Kitchen?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We saw a gap for premium, halal, lateâ€‘night takeaway in Blackburn that did not compromise on quality."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What makes you different from other burger takeaways?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Smashed Angus beef, fresh buttermilk chicken, inâ€‘house sauces. No frozen patties. No preâ€‘packed sauces."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is Rack City Kitchen a franchise?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Not yet. But we are actively exploring franchise opportunities. Visit our Franchise page."
                                              }
                       }
                   ]
}
</script>


  <style>
    body .about-sections {
      background: var(--black);
      padding: clamp(44px, 5vw, 72px) clamp(18px, 4vw, 56px);
    }

    body .about-sections-inner {
      width: min(1440px, 100%);
      margin: 0 auto;
      display: grid;
      gap: 0;
    }

    body .about-split {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(360px, 0.72fr);
      gap: clamp(30px, 5vw, 80px);
      align-items: center;
    }

    body .about-split.reverse {
      grid-template-columns: minmax(360px, 0.72fr) minmax(0, 1fr);
    }

    body .about-copy { max-width: 820px; }
    body .about-copy .section-tag { margin-bottom: 18px; }

    body .about-title {
      margin: 0 0 22px;
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(64px, 7.2vw, 118px);
      line-height: .9;
      letter-spacing: 0;
      color: var(--white);
    }

    body .about-copy p,
    body .about-lead {
      margin: 0 0 18px;
      max-width: 780px;
      color: rgba(255,255,255,.62);
      font-size: 16px;
      font-weight: 300;
      line-height: 1.85;
    }

    body .about-media {
      margin: 0;
      min-height: 360px;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 8px;
      background: var(--off-black);
    }

    body .about-media img {
      width: 100%;
      height: 100%;
      min-height: 360px;
      object-fit: cover;
      display: block;
      filter: saturate(.95) contrast(1.05);
      transition: transform .45s var(--ease-out), filter .45s var(--ease-out);
    }

    body .about-media:hover img {
      transform: scale(1.035);
      filter: saturate(1.05) contrast(1.08);
    }

    body .about-values {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
    }

    body .about-value {
      min-height: 150px;
      padding: 26px;
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 8px;
      background: rgba(255,255,255,.035);
    }

    body .about-value h3 {
      margin: 0 0 10px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 24px;
      line-height: 1;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--white);
    }

    body .about-value p {
      margin: 0;
      color: rgba(255,255,255,.62);
      font-size: 14px;
      font-weight: 300;
      line-height: 1.65;
    }

    body .about-review-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
    }

    body .about-review {
      padding: 30px;
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 8px;
      background: rgba(255,255,255,.035);
    }

    body .about-review span {
      display: block;
      margin-bottom: 14px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--accent);
    }

    body .about-review p {
      margin: 0;
      color: rgba(255,255,255,.76);
      font-family: 'DM Serif Display', serif;
      font-size: 18px;
      line-height: 1.45;
    }

    body .about-faq-list {
      display: grid;
      gap: 2px;
      width: 100%;
      max-width: none;
    }

    body .about-faq-list .doc-faq-item {
      max-width: none;
    }

    @media (max-width: 980px) {
      body .about-split,
      body .about-split.reverse { grid-template-columns: 1fr; }
      body .about-split.reverse .about-media { order: 2; }
      body .about-values,
      body .about-review-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 620px) {
      body .about-sections { padding-inline: 16px; }
      body .about-media,
      body .about-media img { min-height: 320px; }
      body .about-values,
      body .about-review-grid { grid-template-columns: 1fr; }
    }
  </style>
HTML,
    ],
    'burger-delivery-blackburn' => [
        'title' => <<<'HTML'
Burger Delivery Blackburn | Halal Takeaway Delivered
HTML,
        'description' => <<<'HTML'
Smash burgers, chicken burgers and parmasans delivered. Â£2 delivery. 4.6â˜… rating. Minimum order Â£15.
HTML,
        'body_class' => <<<'HTML'
burger-delivery-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'burger-delivery-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Burger Delivery Blackburn | Halal Takeaway Delivered">
<meta property="og:description" content="Smash burgers, chicken burgers and parmasans delivered. Â£2 delivery. 4.6â˜… rating. Minimum order Â£15.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'burger-delivery-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Burger Delivery Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'burger-delivery-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "How much is delivery?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Standard delivery charge Â£2. Minimum order Â£15."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Darwen?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Selected BB3 postcodes only. Enter your full postcode at checkout to confirm."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "How long does delivery take?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We aim for 45 minutes. Times vary during busy periods."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I collect my order?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Select collection at checkout. Address: 36 Copy Nook, Blackburn."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.burger-delivery-page .inner-editorial-shell {
      display: block !important;
    }

    body.burger-delivery-page .doc-media-panel {
      display: none !important;
    }

    body.burger-delivery-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.burger-delivery-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.burger-delivery-page .doc-content-flow > .doc-text:first-of-type {
      max-width: 860px !important;
    }

    body.burger-delivery-page .delivery-detail-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.burger-delivery-page .delivery-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 58px;
      max-width: 100%;
    }

    body.burger-delivery-page .delivery-panel .doc-heading {
      margin-top: 0 !important;
      max-width: 100% !important;
    }

    body.burger-delivery-page .delivery-panel .doc-heading::before {
      display: none !important;
    }

    body.burger-delivery-page .delivery-zone-grid,
    body.burger-delivery-page .delivery-step-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      margin-top: 22px;
      max-width: 100%;
    }

    body.burger-delivery-page .delivery-zone-grid .doc-text,
    body.burger-delivery-page .delivery-zone-grid .doc-feature-line,
    body.burger-delivery-page .delivery-step-grid .doc-text,
    body.burger-delivery-page .delivery-step-grid .doc-feature-line {
      max-width: none !important;
      min-height: 130px;
      margin: 0 !important;
      padding: 24px 24px 24px 58px !important;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
      color: rgba(255,255,255,0.74) !important;
      position: relative;
    }

    body.burger-delivery-page .delivery-zone-grid .doc-text::before,
    body.burger-delivery-page .delivery-step-grid .doc-text::before {
      content: '+';
      position: absolute;
      left: 24px;
      top: 22px;
      font-family: 'Bebas Neue', sans-serif;
      color: var(--white);
      font-size: 22px;
      line-height: 1;
    }

    body.burger-delivery-page .delivery-panel > .doc-text {
      max-width: 860px !important;
    }

    body.burger-delivery-page .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.burger-delivery-page .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 980px) {
      body.burger-delivery-page .delivery-zone-grid,
      body.burger-delivery-page .delivery-step-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 620px) {
      body.burger-delivery-page .delivery-zone-grid,
      body.burger-delivery-page .delivery-step-grid {
        grid-template-columns: 1fr;
      }

      body.burger-delivery-page .delivery-detail-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'chicken-burgers-blackburn' => [
        'title' => <<<'HTML'
Chicken Burgers Blackburn | Buttermilk Crispy Chicken
HTML,
        'description' => <<<'HTML'
Buttermilk chicken burgers, spicy or classic. Made fresh. 4.6â˜… Google rating. Â£2 delivery. Order online.
HTML,
        'body_class' => <<<'HTML'
category-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'chicken-burgers-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Chicken Burgers Blackburn | Buttermilk Crispy Chicken">
<meta property="og:description" content="Buttermilk chicken burgers, spicy or classic. Made fresh. 4.6â˜… Google rating. Â£2 delivery. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'chicken-burgers-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Chicken Burgers Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'chicken-burgers-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Are your chicken burgers halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. 100% halal chicken."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is the Drip Burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Buttermilk fried spicy chicken fillet dipped in spicy drip sauce, served on a seeded bun with lettuce and mayo."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Rishton?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.category-page .inner-editorial-shell {
      display: block !important;
    }

    body.category-page .doc-media-panel {
      display: none !important;
    }

    body.category-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.category-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.category-page .doc-content-flow > .doc-text:first-of-type,
    body.category-page .doc-content-flow > .doc-feature-line:first-of-type,
    body.category-page .doc-callout {
      max-width: 860px !important;
    }

    body.category-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
      margin: 28px 0 58px !important;
    }

    body.category-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.category-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.category-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.category-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.category-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.category-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.category-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    body.category-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
      margin-top: 58px !important;
      padding-top: 28px !important;
      border-top: 1px solid currentColor;
    }

    body.category-page .doc-content-flow > .doc-heading::before {
      display: none !important;
    }

    body.category-page .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.category-page .doc-content-flow > .doc-heading + .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
    }

    body.category-page .category-order-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.category-page .doc-content-flow > .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1080px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 760px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 520px) {
      body.category-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.category-page .category-order-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'contact' => [
        'title' => <<<'HTML'
Contact Rack City Kitchen | Blackburn Takeaway
HTML,
        'description' => <<<'HTML'
Call 01254 483472 or visit 36 Copy Nook, Blackburn. Open for delivery and collection. 4.6â˜… rating.
HTML,
        'body_class' => <<<'HTML'
contact-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'contact' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Contact Rack City Kitchen | Blackburn Takeaway">
<meta property="og:description" content="Call 01254 483472 or visit 36 Copy Nook, Blackburn. Open for delivery and collection. 4.6â˜… rating.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'contact' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Contact",
                                "item":  "<?php echo esc_url( rackcity_url( 'contact' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Home",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "01254 483472"
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is your address?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "36 Copy Nook, Blackburn, BB1 3AN"
                                              }
                       }
                   ]
}
</script>


  <style>
    body.contact-page .inner-editorial-shell {
      display: block !important;
    }

    body.contact-page .doc-media-panel {
      display: none !important;
    }

    body.contact-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.contact-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.contact-page .contact-card-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      margin: 28px 0 58px;
      max-width: 100%;
    }

    body.contact-page .contact-card {
      min-width: 0;
      min-height: 190px;
      padding: 24px;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
    }

    body.contact-page .contact-card .doc-heading {
      margin: 0 0 16px !important;
      max-width: 100% !important;
    }

    body.contact-page .contact-card .doc-heading::before {
      display: none !important;
    }

    body.contact-page .contact-card .doc-text,
    body.contact-page .contact-card .doc-feature-line {
      max-width: none !important;
      margin: 0 !important;
      padding: 0 !important;
      border: 0 !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    body.contact-page .contact-card .doc-feature-line::before {
      display: none !important;
    }

    body.contact-page .contact-hours-card {
      grid-column: span 2;
    }

    body.contact-page .contact-hours-list {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px 18px;
    }

    body.contact-page .contact-hours-list p {
      max-width: none !important;
      margin: 0 !important;
      padding: 0 0 10px !important;
      border: 0 !important;
      border-bottom: 1px solid rgba(255,255,255,0.08) !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    body.contact-page .contact-hours-card > .doc-text {
      margin-top: 18px !important;
    }

    body.contact-page .contact-service-panel {
      display: grid;
      grid-template-columns: minmax(260px, 0.42fr) minmax(0, 0.58fr);
      gap: 28px;
      align-items: start;
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 34px;
    }

    body.contact-page .contact-service-panel .doc-heading {
      margin: 0 !important;
      max-width: 100% !important;
    }

    body.contact-page .contact-service-panel .doc-heading::before {
      display: none !important;
    }

    body.contact-page .contact-service-panel .doc-text {
      max-width: none !important;
      margin: 0 !important;
      padding: 24px 0 0 28px !important;
      border-left: 1px solid currentColor;
    }

    body.contact-page .contact-delivery-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.contact-page .contact-map-section {
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 58px;
    }

    body.contact-page .contact-map-section .doc-heading {
      margin-top: 0 !important;
      max-width: 100% !important;
    }

    body.contact-page .contact-map-section .doc-heading::before {
      display: none !important;
    }

    body.contact-page .contact-map-frame {
      width: 100%;
      min-height: 360px;
      margin-top: 22px;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      overflow: hidden;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
    }

    body.contact-page .contact-map-frame iframe {
      width: 100%;
      height: 360px;
      display: block;
      border: 0;
      filter: grayscale(1) contrast(1.05);
    }

    body.contact-page .contact-map-section .cta-row {
      margin-top: 18px;
    }

    @media (max-width: 980px) {
      body.contact-page .contact-card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 700px) {
      body.contact-page .contact-card-grid,
      body.contact-page .contact-hours-list,
      body.contact-page .contact-service-panel {
        grid-template-columns: 1fr;
      }

      body.contact-page .contact-hours-card {
        grid-column: auto;
      }

      body.contact-page .contact-service-panel .doc-text {
        padding: 18px 0 0 !important;
        border-left: 0;
        border-top: 1px solid currentColor;
      }

      body.contact-page .contact-delivery-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'delivery-areas' => [
        'title' => <<<'HTML'
Burger Delivery Accrington, Darwen, Rishton | Rack City Kitchen
HTML,
        'description' => <<<'HTML'
We deliver halal smash burgers to Accrington, Darwen, Rishton, Great Harwood and Oswaldtwistle. Check your postcode.
HTML,
        'body_class' => <<<'HTML'
delivery-areas-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'delivery-areas' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Burger Delivery Accrington, Darwen, Rishton | Rack City Kitchen">
<meta property="og:description" content="We deliver halal smash burgers to Accrington, Darwen, Rishton, Great Harwood and Oswaldtwistle. Check your postcode.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'delivery-areas' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Delivery Areas",
                                "item":  "<?php echo esc_url( rackcity_url( 'delivery-areas' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Darwen?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes, but only selected BB3 postcodes. Always check at checkout."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "How much is delivery to Accrington?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Standard delivery charge Â£2. Minimum order Â£15."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is the minimum order for delivery?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Â£15."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.delivery-areas-page .inner-editorial-shell {
      display: block !important;
    }

    body.delivery-areas-page .doc-media-panel {
      display: none !important;
    }

    body.delivery-areas-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
    }

    body.delivery-areas-page .doc-page-heading,
    body.delivery-areas-page .doc-text,
    body.delivery-areas-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
    }

    body.delivery-areas-page .delivery-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid currentColor;
      border-radius: 8px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.5px;
      color: var(--white);
    }

    body.delivery-areas-page .delivery-highlight span + span {
      padding-left: 10px;
      border-left: 1px solid currentColor;
    }

    body.delivery-areas-page .delivery-town-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      grid-auto-rows: 1fr;
      gap: 22px;
      margin: 24px 0 58px;
    }

    body.delivery-areas-page .delivery-town-card {
      display: grid;
      gap: 14px;
      min-height: 180px;
      padding: 26px;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 8px;
      background: rgba(255,255,255,0.03);
    }

    body.delivery-areas-page .delivery-town-card .doc-text,
    body.delivery-areas-page .delivery-town-card .doc-feature-line {
      max-width: none !important;
      margin: 0 !important;
      padding: 0 !important;
      border: 0 !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    body.delivery-areas-page .delivery-town-card .doc-text:first-child {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 24px !important;
      font-weight: 700 !important;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--white) !important;
      line-height: 1.05 !important;
    }

    body.delivery-areas-page .delivery-town-card .doc-text:nth-child(2) {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 34px !important;
      line-height: 1 !important;
      color: var(--white) !important;
    }

    body.delivery-areas-page .delivery-town-card .doc-feature-line::before {
      display: none !important;
    }

    body.delivery-areas-page .delivery-check-section {
      display: grid;
      grid-template-columns: minmax(260px, 0.42fr) minmax(0, 0.58fr);
      gap: 28px;
      align-items: start;
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 34px;
    }

    body.delivery-areas-page .delivery-check-section .doc-heading {
      margin: 0 !important;
    }

    body.delivery-areas-page .delivery-check-section .doc-heading::before {
      display: none !important;
    }

    body.delivery-areas-page .delivery-check-section .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
      padding: 24px 0 0 28px !important;
      border-left: 1px solid currentColor;
    }

    body.delivery-areas-page .delivery-check-section + .doc-heading,
    body.delivery-areas-page .delivery-check-section + .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1180px) {
      body.delivery-areas-page .delivery-town-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }
    }

    @media (max-width: 860px) {
      body.delivery-areas-page .delivery-town-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      body.delivery-areas-page .delivery-check-section {
        grid-template-columns: 1fr;
      }

      body.delivery-areas-page .delivery-check-section .doc-text {
        padding: 0 !important;
        border-left: 0;
      }
    }

    @media (max-width: 560px) {
      body.delivery-areas-page .delivery-town-grid {
        grid-template-columns: 1fr;
      }

      body.delivery-areas-page .delivery-highlight {
        margin: 12px 0 0;
      }
    }
  </style>
HTML,
    ],
    'faq' => [
        'title' => <<<'HTML'
Rack City Kitchen FAQ | Delivery, Halal, Opening Hours
HTML,
        'description' => <<<'HTML'
Answers to common questions about Rack City Kitchen. Delivery, halal, menu, franchise. 4.6â˜… rating.
HTML,
        'body_class' => <<<'HTML'
info-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'faq' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Rack City Kitchen FAQ | Delivery, Halal, Opening Hours">
<meta property="og:description" content="Answers to common questions about Rack City Kitchen. Delivery, halal, menu, franchise. 4.6â˜… rating.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'faq' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "FAQ",
                                "item":  "<?php echo esc_url( rackcity_url( 'faq' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "How much is delivery?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Standard delivery charge Â£2. Minimum order Â£15."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is the minimum order for delivery?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Â£15."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Darwen?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Selected BB3 postcodes only. Enter your full postcode at checkout to confirm."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Accrington?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "How long does delivery take?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We aim for 45 minutes. Times vary during busy periods."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What are the last orders for delivery?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Last delivery orders at 23:10."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is Rack City Kitchen halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Fully halal certified. All meat from approved halal suppliers."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Are your ingredients halal certified?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. All meat is sourced from approved halal suppliers."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I see your halal certificate?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Available in store and on request."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is a smash burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "A beef patty pressed thin on a hot grill. Crispy edges, juicy centre."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is a parmasan?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Breaded chicken with bechamel sauce and cheese. Rack City Kitchen serves a halal version."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What are loaded fries?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "French fries with toppings like cheese, sauce and meat. We offer Donner on Chips and Spice Bag."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you have vegetarian options?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Limited. Please ask staff."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "How do I order online?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Click the Order Online button on our website. Redirected to secure ordering system."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I collect my order?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Select collection at checkout. Address: 36 Copy Nook, Blackburn."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What payment methods do you accept?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Card, Apple Pay, Google Pay through our online ordering system."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you have a loyalty programme?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "In development. Follow us on social media for updates."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "How can I open a Rack City Kitchen franchise?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Visit our Franchise page or email Info@rackcitykitchen.com."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do I need restaurant experience?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "No. Full training provided."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is the investment range?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Contact us for details."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is your phone number?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "01254 483472."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is your address?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "36 Copy Nook, Blackburn, BB1 3AN."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What are your opening hours?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Monday 11:00â€‘23:40, Tuesday Closed, Wednesday 11:00â€‘23:40, Thursday 11:00â€‘23:40, Friday 15:45â€‘23:40, Saturday 15:45â€‘23:40, Sunday 15:45â€‘23:40. Last delivery orders at 23:10. Last collection orders at 23:30."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.info-page .inner-editorial-shell {
      display: block !important;
    }

    body.info-page .doc-media-panel {
      display: none !important;
    }

    body.info-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.info-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.info-page .doc-content-flow > .doc-text:first-of-type {
      max-width: 860px !important;
    }

    body.info-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
      margin-top: 58px !important;
      padding-top: 28px !important;
      border-top: 1px solid currentColor;
    }

    body.info-page .doc-content-flow > .doc-heading::before {
      display: none !important;
    }

    body.info-page .doc-faq-item {
      max-width: 100% !important;
    }
  </style>
HTML,
    ],
    'franchise' => [
        'title' => <<<'HTML'
Rack City Kitchen Franchise | Own A Premium Burger Brand
HTML,
        'description' => <<<'HTML'
Join the Rack City Kitchen franchise. Premium halal smash burger brand. Selectively exploring opportunities. Enquire now.
HTML,
        'body_class' => <<<'HTML'
franchise-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'franchise' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Rack City Kitchen Franchise | Own A Premium Burger Brand">
<meta property="og:description" content="Join the Rack City Kitchen franchise. Premium halal smash burger brand. Selectively exploring opportunities. Enquire now.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'franchise' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Franchise",
                                "item":  "<?php echo esc_url( rackcity_url( 'franchise' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Do I need restaurant experience?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "No. We provide full training. Experience in hospitality or business management is helpful."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is the investment range?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Contact us for the latest franchise disclosure document."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you offer multiâ€‘unit franchises?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. We actively seek multiâ€‘unit partners."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Where are you looking to open next?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Lancashire, Greater Manchester, North West. Strong opportunities elsewhere considered."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is the brand halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. 100% halal. Core part of our identity and customer promise."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.franchise-page .inner-editorial-shell {
      display: block !important;
    }

    body.franchise-page .doc-media-panel {
      display: none !important;
    }

    body.franchise-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.franchise-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.franchise-page .doc-content-flow > .doc-text:first-of-type {
      max-width: 820px !important;
    }

    body.franchise-page .franchise-feature-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      margin: 24px 0 58px;
      max-width: 100%;
    }

    body.franchise-page .franchise-feature-grid .doc-feature-line,
    body.franchise-page .franchise-feature-grid .doc-text {
      max-width: none !important;
      min-height: 150px;
      margin: 0 !important;
      padding: 24px 24px 24px 58px !important;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
      color: rgba(255,255,255,0.74) !important;
      position: relative;
    }

    body.franchise-page .franchise-feature-grid .doc-text::before {
      content: '+';
      position: absolute;
      left: 24px;
      top: 22px;
      font-family: 'Bebas Neue', sans-serif;
      color: var(--white);
      font-size: 22px;
      line-height: 1;
    }

    body.franchise-page .franchise-testimonial-section,
    body.franchise-page .franchise-investment-section,
    body.franchise-page .franchise-enquiry-section,
    body.franchise-page .franchise-faq-section {
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 58px;
      max-width: 100%;
    }

    body.franchise-page .franchise-testimonial-section .doc-heading,
    body.franchise-page .franchise-investment-section .doc-heading,
    body.franchise-page .franchise-enquiry-section .doc-heading,
    body.franchise-page .franchise-faq-section .doc-heading {
      margin-top: 0 !important;
      max-width: 100% !important;
    }

    body.franchise-page .franchise-testimonial-section .doc-heading::before,
    body.franchise-page .franchise-investment-section .doc-heading::before,
    body.franchise-page .franchise-enquiry-section .doc-heading::before,
    body.franchise-page .franchise-faq-section .doc-heading::before {
      display: none !important;
    }

    body.franchise-page .franchise-testimonial,
    body.franchise-page .franchise-testimonial-section .doc-text:last-child {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 8px;
      background: linear-gradient(180deg,var(--charcoal),var(--off-black));
      box-shadow: 0 24px 70px rgba(0,0,0,.28);
      font-family: 'DM Serif Display', serif;
      font-size: clamp(23px,2.2vw,34px) !important;
      line-height: 1.18 !important;
      color: rgba(255,255,255,0.92) !important;
    }

    body.franchise-page .franchise-investment-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      margin-top: 20px;
    }

    body.franchise-page .franchise-investment-grid .doc-text,
    body.franchise-page .franchise-investment-grid .doc-feature-line {
      max-width: none !important;
      margin: 0 !important;
      min-height: 140px;
      padding: 24px !important;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
    }

    body.franchise-page .franchise-enquiry-section {
      display: grid;
      grid-template-columns: minmax(260px, 0.42fr) minmax(0, 0.58fr);
      gap: 28px;
      align-items: start;
    }

    body.franchise-page .franchise-enquiry-content {
      padding: 24px 0 0 28px;
      border-left: 1px solid currentColor;
    }

    body.franchise-page .franchise-enquiry-section .doc-text {
      max-width: none !important;
      margin: 0 !important;
      padding: 0 !important;
      border-left: 0;
    }

    body.franchise-page .franchise-enquiry-form {
      display: grid;
      gap: 14px;
      margin-top: 22px;
    }

    body.franchise-page .franchise-form-row {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }

    body.franchise-page .franchise-enquiry-form label {
      display: grid;
      gap: 8px;
      min-width: 0;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.72);
    }

    body.franchise-page .franchise-enquiry-form input,
    body.franchise-page .franchise-enquiry-form textarea {
      width: 100%;
      min-width: 0;
      border: 1px solid rgba(255,255,255,0.14);
      border-radius: 6px;
      background: rgba(255,255,255,0.045);
      color: var(--white);
      padding: 14px 15px;
      font: 400 15px/1.4 'Barlow', sans-serif;
      outline: none;
    }

    body.franchise-page .franchise-enquiry-form textarea {
      min-height: 130px;
      resize: vertical;
    }

    body.franchise-page .franchise-enquiry-form input:focus,
    body.franchise-page .franchise-enquiry-form textarea:focus {
      border-color: rgba(255,255,255,0.5);
      background: rgba(255,255,255,0.07);
    }

    body.franchise-page .franchise-enquiry-form button {
      justify-self: start;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      background: var(--white);
      color: var(--black);
      padding: 13px 20px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 16px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
    }

    body.franchise-page .franchise-faq-section .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 980px) {
      body.franchise-page .franchise-feature-grid,
      body.franchise-page .franchise-investment-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 700px) {
      body.franchise-page .franchise-feature-grid,
      body.franchise-page .franchise-investment-grid,
      body.franchise-page .franchise-enquiry-section {
        grid-template-columns: 1fr;
      }

      body.franchise-page .franchise-enquiry-content {
        padding: 18px 0 0 !important;
        border-left: 0;
        border-top: 1px solid currentColor;
      }

      body.franchise-page .franchise-form-row {
        grid-template-columns: 1fr;
      }
    }
  </style>
HTML,
    ],
    'halal-food-blackburn' => [
        'title' => <<<'HTML'
Halal Food Blackburn | Certified Halal Takeaway
HTML,
        'description' => <<<'HTML'
100% halal smash burgers, chicken burgers and parmasans. 4.6â˜… Google rating. Â£2 delivery. Order online.
HTML,
        'body_class' => <<<'HTML'
halal-food-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'halal-food-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Halal Food Blackburn | Certified Halal Takeaway">
<meta property="og:description" content="100% halal smash burgers, chicken burgers and parmasans. 4.6â˜… Google rating. Â£2 delivery. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'halal-food-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Halal Food Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'halal-food-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Is Rack City Kitchen halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Fully halal certified. All meat from approved halal suppliers."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Are your ingredients halal certified?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. All meat is sourced from approved halal suppliers."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I see your halal certificate?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes â€“ in store or on request."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver halal food to Darwen?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Selected BB3 postcodes only. Enter your full postcode at checkout to confirm."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.halal-food-page .inner-editorial-shell {
      display: block !important;
    }

    body.halal-food-page .doc-media-panel {
      display: none !important;
    }

    body.halal-food-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
    }

    body.halal-food-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.halal-food-page .doc-content-flow > .doc-feature-line:first-of-type {
      max-width: 860px !important;
    }

    body.halal-food-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
    }

    body.halal-food-page .doc-info-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
      border: 0 !important;
      background: transparent !important;
      margin: 24px 0 58px !important;
    }

    body.halal-food-page .doc-info-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      min-height: 190px !important;
      border: 1px solid rgba(255,255,255,0.08) !important;
      border-radius: 8px !important;
    }

    body.halal-food-page .doc-info-card h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.halal-food-page .halal-content-panels {
      display: grid;
      gap: 34px;
      margin-top: 58px;
      max-width: 100%;
    }

    body.halal-food-page .halal-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
    }

    body.halal-food-page .halal-panel .doc-heading {
      margin-top: 0 !important;
    }

    body.halal-food-page .halal-panel .doc-heading::before {
      display: none !important;
    }

    body.halal-food-page .halal-review-section {
      max-width: 100%;
    }

    body.halal-food-page .halal-review-section .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.halal-food-page .halal-delivery-section {
      display: grid;
      grid-template-columns: minmax(260px, 0.42fr) minmax(0, 0.58fr);
      gap: 28px;
      align-items: start;
      max-width: 100%;
    }

    body.halal-food-page .halal-delivery-section .doc-heading {
      margin-bottom: 0 !important;
    }

    body.halal-food-page .halal-delivery-section .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
      padding: 24px 0 0 28px !important;
      border-left: 1px solid currentColor;
    }

    body.halal-food-page .halal-delivery-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid currentColor;
      border-radius: 8px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.5px;
      color: var(--white);
    }

    body.halal-food-page .halal-delivery-highlight span + span {
      padding-left: 10px;
      border-left: 1px solid currentColor;
    }

    body.halal-food-page .halal-content-panels + .doc-heading,
    body.halal-food-page .halal-content-panels + .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1180px) {
      body.halal-food-page .doc-info-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 860px) {
      body.halal-food-page .doc-info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }

      body.halal-food-page .halal-delivery-section {
        grid-template-columns: 1fr;
      }

      body.halal-food-page .halal-delivery-section .doc-text {
        padding: 0 !important;
        border-left: 0;
      }

      body.halal-food-page .halal-delivery-highlight {
        margin: 12px 0 0;
      }
    }

    @media (max-width: 560px) {
      body.halal-food-page .doc-info-grid {
        grid-template-columns: 1fr !important;
      }
    }
  </style>
HTML,
    ],
    'late-night-takeaway-blackburn' => [
        'title' => <<<'HTML'
Late Night Takeaway Blackburn | Open Late Thursday To Monday
HTML,
        'description' => <<<'HTML'
Late night burgers, loaded fries and parmasans. Open Thursdayâ€“Monday until 23:40. 4.6â˜… rating. Order online.
HTML,
        'body_class' => <<<'HTML'
late-night-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'late-night-takeaway-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Late Night Takeaway Blackburn | Open Late Thursday To Monday">
<meta property="og:description" content="Late night burgers, loaded fries and parmasans. Open Thursdayâ€“Monday until 23:40. 4.6â˜… rating. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'late-night-takeaway-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Late Night Takeaway Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'late-night-takeaway-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Craving a smash burger at 11pm?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We are open late. Thursday to Monday until 23:40. Order online for delivery or collection. Last delivery orders at 23:10. Last collection orders at 23:30."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "How late are you open?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Thursdayâ€“Monday until 23:40. Last delivery orders at 23:10."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver late night?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes â€“ we deliver across Blackburn and selected surrounding areas. Order online."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is your best late night burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "The OG Smash Burger."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.late-night-page .inner-editorial-shell {
      display: block !important;
    }

    body.late-night-page .doc-media-panel {
      display: none !important;
    }

    body.late-night-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.late-night-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.late-night-page .doc-content-flow > .doc-faq-item:first-of-type {
      max-width: 860px !important;
      margin-top: 0 !important;
    }

    body.late-night-page .late-night-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 58px;
      max-width: 100%;
    }

    body.late-night-page .late-night-panel .doc-heading {
      margin-top: 0 !important;
      max-width: 100% !important;
    }

    body.late-night-page .late-night-panel .doc-heading::before {
      display: none !important;
    }

    body.late-night-page .late-night-hours-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
      margin-top: 22px;
      max-width: 100%;
    }

    body.late-night-page .late-night-hours-grid .doc-text,
    body.late-night-page .late-night-hours-grid .doc-feature-line {
      max-width: none !important;
      min-height: 120px;
      margin: 0 !important;
      padding: 22px 22px 22px 56px !important;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
      color: rgba(255,255,255,0.74) !important;
      position: relative;
    }

    body.late-night-page .late-night-hours-grid .doc-text::before {
      content: '+';
      position: absolute;
      left: 24px;
      top: 22px;
      font-family: 'Bebas Neue', sans-serif;
      color: var(--white);
      font-size: 22px;
      line-height: 1;
    }

    body.late-night-page .doc-tile-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      max-width: 100% !important;
      margin: 28px 0 0 !important;
      border: 0 !important;
      background: transparent !important;
    }

    body.late-night-page .doc-tile-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 8px;
      grid-template-rows: auto 1fr !important;
    }

    body.late-night-page .doc-tile-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      object-fit: cover !important;
    }

    body.late-night-page .doc-tile-card h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
    }

    body.late-night-page .late-delivery-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.late-night-page .late-night-panel > .doc-text {
      max-width: 100% !important;
    }

    body.late-night-page .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.late-night-page .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1080px) {
      body.late-night-page .doc-tile-grid,
      body.late-night-page .late-night-hours-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 760px) {
      body.late-night-page .doc-tile-grid,
      body.late-night-page .late-night-hours-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 520px) {
      body.late-night-page .doc-tile-grid,
      body.late-night-page .late-night-hours-grid {
        grid-template-columns: 1fr !important;
      }

      body.late-night-page .late-delivery-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'loaded-fries-blackburn' => [
        'title' => <<<'HTML'
Loaded Fries Blackburn | Donner on Chips &amp; Spice Bag
HTML,
        'description' => <<<'HTML'
Donner on chips and spice bag in Blackburn. Â£2 delivery. 4.6â˜… Google rating. Order online.
HTML,
        'body_class' => <<<'HTML'
category-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'loaded-fries-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Loaded Fries Blackburn | Donner on Chips &amp; Spice Bag">
<meta property="og:description" content="Donner on chips and spice bag in Blackburn. Â£2 delivery. 4.6â˜… Google rating. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'loaded-fries-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Loaded Fries Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'loaded-fries-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "What are loaded fries?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "French fries with cheese, sauce and meat toppings. At Rack City Kitchen, we offer Donner on Chips and Spice Bag."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Are loaded fries halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. All toppings use halalâ€‘certified ingredients."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I add extra toppings?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes â€“ extra cheese, donner or chicken (subject to availability)."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.category-page .inner-editorial-shell {
      display: block !important;
    }

    body.category-page .doc-media-panel {
      display: none !important;
    }

    body.category-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.category-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.category-page .doc-content-flow > .doc-text:first-of-type,
    body.category-page .doc-content-flow > .doc-feature-line:first-of-type,
    body.category-page .doc-callout {
      max-width: 860px !important;
    }

    body.category-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
      margin: 28px 0 58px !important;
    }

    body.category-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.category-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.category-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.category-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.category-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.category-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.category-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    body.category-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
      margin-top: 58px !important;
      padding-top: 28px !important;
      border-top: 1px solid currentColor;
    }

    body.category-page .doc-content-flow > .doc-heading::before {
      display: none !important;
    }

    body.category-page .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.category-page .doc-content-flow > .doc-heading + .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
    }

    body.category-page .category-order-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.category-page .doc-content-flow > .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1080px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 760px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 520px) {
      body.category-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.category-page .category-order-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'menu' => [
        'title' => <<<'HTML'
Full Menu | Rack City Kitchen Blackburn
HTML,
        'description' => <<<'HTML'
Full menu at Rack City Kitchen Blackburn. Halal smash burgers, pizzas, parmasans, wraps, peri chicken and more. Â£2 delivery. Order online.
HTML,
        'body_class' => <<<'HTML'
menu-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Full Menu | Rack City Kitchen Blackburn">
<meta property="og:description" content="Full menu at Rack City Kitchen Blackburn. Halal smash burgers, pizzas, parmasans, wraps, peri chicken and more. Â£2 delivery. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Menu",
                                "item":  "<?php echo esc_url( rackcity_url( 'menu' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Rack City Kitchen",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Our full menu includes smash burgers, pizzas, boxes, parmasans, donner, spice bag, burritos, wraps, tenders, wings, milkshakes, desserts, peri chicken, cheese pulls and special offers."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.menu-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
    }

    body.menu-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.menu-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.menu-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.menu-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.menu-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.menu-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.menu-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    @media (max-width: 1180px) {
      body.menu-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 860px) {
      body.menu-page .doc-item-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 560px) {
      body.menu-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.menu-page .doc-item-card img {
        height: 190px !important;
      }
    }
  </style>
HTML,
    ],
    'parmasans-blackburn' => [
        'title' => <<<'HTML'
Parmasans Blackburn | Halal Chicken Parmo
HTML,
        'description' => <<<'HTML'
Halal chicken parmasans with stir fry donner, pepperoni or peri peri. 4.6â˜… Google rating. Â£2 delivery. Order online.
HTML,
        'body_class' => <<<'HTML'
parmasans-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'parmasans-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Parmasans Blackburn | Halal Chicken Parmo">
<meta property="og:description" content="Halal chicken parmasans with stir fry donner, pepperoni or peri peri. 4.6â˜… Google rating. Â£2 delivery. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'parmasans-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Parmasans Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'parmasans-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "What is a parmasan?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Breaded chicken with bechamel sauce and melted cheese."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is your parmasan halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Halal chicken and halalâ€‘certified beef toppings."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver parmasans to Accrington?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.parmasans-page .inner-editorial-shell {
      display: block !important;
    }

    body.parmasans-page .doc-media-panel {
      display: none !important;
    }

    body.parmasans-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
    }

    body.parmasans-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.parmasans-page .doc-content-flow > .doc-text:first-of-type,
    body.parmasans-page .doc-callout {
      max-width: 860px !important;
    }

    body.parmasans-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
    }

    body.parmasans-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
    }

    body.parmasans-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.parmasans-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.parmasans-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.parmasans-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.parmasans-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.parmasans-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.parmasans-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    body.parmasans-page .parmasans-content-panels {
      display: grid;
      gap: 34px;
      margin-top: 58px;
      max-width: 100%;
    }

    body.parmasans-page .parmasans-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
    }

    body.parmasans-page .parmasans-panel .doc-heading {
      margin-top: 0 !important;
    }

    body.parmasans-page .parmasans-panel .doc-heading::before {
      display: none !important;
    }

    body.parmasans-page .parmasans-review-section .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.parmasans-page .parmasans-order-section {
      display: grid;
      grid-template-columns: minmax(260px, 0.42fr) minmax(0, 0.58fr);
      gap: 28px;
      align-items: start;
      max-width: 100%;
    }

    body.parmasans-page .parmasans-order-section .doc-heading {
      margin-bottom: 0 !important;
    }

    body.parmasans-page .parmasans-order-section .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
      padding: 24px 0 0 28px !important;
      border-left: 1px solid currentColor;
    }

    body.parmasans-page .parmasans-order-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid currentColor;
      border-radius: 8px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.5px;
      color: var(--white);
    }

    body.parmasans-page .parmasans-order-highlight span + span {
      padding-left: 10px;
      border-left: 1px solid currentColor;
    }

    body.parmasans-page .parmasans-content-panels + .doc-heading,
    body.parmasans-page .parmasans-content-panels + .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1180px) {
      body.parmasans-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 860px) {
      body.parmasans-page .doc-item-grid,
      body.parmasans-page .parmasans-order-section {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }

      body.parmasans-page .parmasans-order-section {
        grid-template-columns: 1fr !important;
      }

      body.parmasans-page .parmasans-order-section .doc-text {
        padding: 0 !important;
        border-left: 0;
      }
    }

    @media (max-width: 560px) {
      body.parmasans-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.parmasans-page .doc-item-card img {
        height: 190px !important;
      }
    }
  </style>
HTML,
    ],
    'pizza-blackburn' => [
        'title' => <<<'HTML'
Pizza Blackburn | Fresh Dough, Halal Toppings
HTML,
        'description' => <<<'HTML'
Fresh dough pizzas with halal toppings. 11 options, 9â€³ and 12â€³. Â£2 delivery. 4.6â˜… Google rating. Order online.
HTML,
        'body_class' => <<<'HTML'
category-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'pizza-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Pizza Blackburn | Fresh Dough, Halal Toppings">
<meta property="og:description" content="Fresh dough pizzas with halal toppings. 11 options, 9â€³ and 12â€³. Â£2 delivery. 4.6â˜… Google rating. Order online.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'pizza-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Pizza Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'pizza-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Are your pizzas halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. All toppings are halal (pepperoni status pending confirmation)."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you do gluten free bases?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Please ask. We will do our best to accommodate."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver pizzas to Accrington?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.category-page .inner-editorial-shell {
      display: block !important;
    }

    body.category-page .doc-media-panel {
      display: none !important;
    }

    body.category-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.category-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.category-page .doc-content-flow > .doc-text:first-of-type,
    body.category-page .doc-content-flow > .doc-feature-line:first-of-type,
    body.category-page .doc-callout {
      max-width: 860px !important;
    }

    body.category-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
      margin: 28px 0 58px !important;
    }

    body.category-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.category-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.category-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.category-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.category-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.category-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.category-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    body.category-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
      margin-top: 58px !important;
      padding-top: 28px !important;
      border-top: 1px solid currentColor;
    }

    body.category-page .doc-content-flow > .doc-heading::before {
      display: none !important;
    }

    body.category-page .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.category-page .doc-content-flow > .doc-heading + .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
    }

    body.category-page .category-order-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.category-page .doc-content-flow > .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1080px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 760px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 520px) {
      body.category-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.category-page .category-order-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'smash-burgers-blackburn' => [
        'title' => <<<'HTML'
Smash Burgers Blackburn | Halal Angus Beef
HTML,
        'description' => <<<'HTML'
Smash burgers made fresh with halal Angus beef. Delivered across Blackburn area. 4.6â˜… Google rating. Â£2 delivery.
HTML,
        'body_class' => <<<'HTML'
smash-burgers-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'smash-burgers-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Smash Burgers Blackburn | Halal Angus Beef">
<meta property="og:description" content="Smash burgers made fresh with halal Angus beef. Delivered across Blackburn area. 4.6â˜… Google rating. Â£2 delivery.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'smash-burgers-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Smash Burgers Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'smash-burgers-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "What is a smash burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "A smash burger is pressed thin on a hot grill for crispy edges."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Are your smash burgers halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. 100% halal Angus beef."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver to Accrington?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I get a double smash burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes â€“ OG Smash has two patties. BigBoy has four."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.smash-burgers-page .inner-editorial-shell {
      display: block !important;
    }

    body.smash-burgers-page .doc-media-panel {
      display: none !important;
    }

    body.smash-burgers-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
    }

    body.smash-burgers-page .doc-text,
    body.smash-burgers-page .doc-callout,
    body.smash-burgers-page .doc-feature-line,
    body.smash-burgers-page .doc-review-card,
    body.smash-burgers-page .doc-faq-item {
      max-width: 860px !important;
    }

    body.smash-burgers-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
    }

    body.smash-burgers-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.smash-burgers-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.smash-burgers-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.smash-burgers-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.smash-burgers-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.smash-burgers-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.smash-burgers-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    body.smash-burgers-page .smash-content-panels {
      display: grid;
      gap: 34px;
      margin-top: 58px;
      max-width: 100%;
    }

    body.smash-burgers-page .smash-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
    }

    body.smash-burgers-page .smash-panel .doc-heading {
      margin-top: 0 !important;
    }

    body.smash-burgers-page .smash-panel .doc-heading::before {
      display: none !important;
    }

    body.smash-burgers-page .smash-feature-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
      margin-top: 20px;
    }

    body.smash-burgers-page .smash-feature-grid .doc-feature-line {
      max-width: none !important;
      height: 100%;
      margin: 0 !important;
    }

    body.smash-burgers-page .smash-review-section {
      max-width: 100%;
    }

    body.smash-burgers-page .smash-review-section .doc-review-card {
      max-width: none !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.smash-burgers-page .smash-order-section {
      display: grid;
      grid-template-columns: minmax(240px, 0.42fr) minmax(0, 0.58fr);
      gap: 28px;
      align-items: start;
      max-width: 100%;
    }

    body.smash-burgers-page .smash-order-section .doc-heading {
      margin-bottom: 0 !important;
    }

    body.smash-burgers-page .smash-order-section .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
      padding: 24px 0 0 28px !important;
      border-left: 1px solid currentColor;
    }

    body.smash-burgers-page .smash-order-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid currentColor;
      border-radius: 8px;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.5px;
      color: var(--white);
    }

    body.smash-burgers-page .smash-order-highlight span + span {
      padding-left: 10px;
      border-left: 1px solid currentColor;
    }

    body.smash-burgers-page .smash-content-panels + .doc-heading,
    body.smash-burgers-page .smash-content-panels + .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1180px) {
      body.smash-burgers-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 860px) {
      body.smash-burgers-page .doc-item-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }

      body.smash-burgers-page .smash-order-section {
        grid-template-columns: 1fr;
      }

      body.smash-burgers-page .smash-order-section .doc-text {
        padding: 0 !important;
        border-left: 0;
      }

      body.smash-burgers-page .smash-order-highlight {
        margin: 12px 0 0;
      }
    }

    @media (max-width: 560px) {
      body.smash-burgers-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.smash-burgers-page .doc-item-card img {
        height: 190px !important;
      }

      body.smash-burgers-page .smash-feature-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
HTML,
    ],
    'stir-fry-donner-blackburn' => [
        'title' => <<<'HTML'
Stir Fry Donner Blackburn | Homemade, Wokâ€‘Fired
HTML,
        'description' => <<<'HTML'
Homemade stir fry donner with peppers and onions. Donner on chips, in pitta, or portion. 4.6â˜… rating. Â£2 delivery.
HTML,
        'body_class' => <<<'HTML'
category-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'stir-fry-donner-blackburn' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="Stir Fry Donner Blackburn | Homemade, Wokâ€‘Fired">
<meta property="og:description" content="Homemade stir fry donner with peppers and onions. Donner on chips, in pitta, or portion. 4.6â˜… rating. Â£2 delivery.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'stir-fry-donner-blackburn' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "Stir Fry Donner Blackburn",
                                "item":  "<?php echo esc_url( rackcity_url( 'stir-fry-donner-blackburn' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "Home",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Homemade donner meat wokâ€‘fried with peppers and onions, served on chips, in pitta, or as a portion."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.category-page .inner-editorial-shell {
      display: block !important;
    }

    body.category-page .doc-media-panel {
      display: none !important;
    }

    body.category-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.category-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.category-page .doc-content-flow > .doc-text:first-of-type,
    body.category-page .doc-content-flow > .doc-feature-line:first-of-type,
    body.category-page .doc-callout {
      max-width: 860px !important;
    }

    body.category-page .doc-item-grid {
      display: grid !important;
      grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
      grid-auto-rows: 1fr !important;
      gap: 22px !important;
      align-items: stretch !important;
      justify-content: stretch !important;
      max-width: 100% !important;
      margin: 28px 0 58px !important;
    }

    body.category-page .doc-item-card {
      min-width: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
    }

    body.category-page .doc-item-card img {
      width: 100% !important;
      aspect-ratio: 16 / 10 !important;
      height: clamp(150px, 12vw, 180px) !important;
      min-height: 0 !important;
      object-fit: cover !important;
    }

    body.category-page .doc-item-body {
      min-width: 0 !important;
      display: grid !important;
      grid-template-rows: auto 1fr !important;
      gap: 16px !important;
    }

    body.category-page .doc-item-top {
      display: grid !important;
      grid-template-columns: minmax(0, 1fr) !important;
      gap: 8px !important;
      min-width: 0 !important;
      align-items: start !important;
    }

    body.category-page .doc-item-top h3 {
      min-width: 0 !important;
      overflow-wrap: break-word !important;
      word-break: normal !important;
      hyphens: none !important;
      line-height: 1.05 !important;
      white-space: normal !important;
    }

    body.category-page .doc-item-price {
      text-align: left !important;
      overflow-wrap: normal !important;
      word-break: normal !important;
      white-space: normal !important;
      font-size: 22px !important;
      max-width: 100% !important;
    }

    body.category-page .doc-item-body p {
      align-self: end !important;
      min-width: 0 !important;
    }

    body.category-page .doc-content-flow > .doc-heading {
      max-width: 100% !important;
      margin-top: 58px !important;
      padding-top: 28px !important;
      border-top: 1px solid currentColor;
    }

    body.category-page .doc-content-flow > .doc-heading::before {
      display: none !important;
    }

    body.category-page .doc-review-card {
      max-width: 100% !important;
      margin: 20px 0 0 !important;
      padding: clamp(30px, 5vw, 56px) !important;
    }

    body.category-page .doc-content-flow > .doc-heading + .doc-text {
      max-width: none !important;
      margin-bottom: 0 !important;
    }

    body.category-page .category-order-highlight {
      display: inline-flex;
      align-items: baseline;
      gap: 10px;
      margin-left: 6px;
      padding: 6px 10px;
      border: 1px solid rgba(255,255,255,0.82);
      border-radius: 6px;
      color: var(--white);
      font-family: 'Barlow Condensed', sans-serif;
      font-weight: 800;
      line-height: 1;
      white-space: nowrap;
    }

    body.category-page .doc-content-flow > .doc-heading ~ .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 1080px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 760px) {
      body.category-page .doc-item-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      }
    }

    @media (max-width: 520px) {
      body.category-page .doc-item-grid {
        grid-template-columns: 1fr !important;
      }

      body.category-page .category-order-highlight {
        margin: 8px 0 0;
      }
    }
  </style>
HTML,
    ],
    'what-is-a-parmo' => [
        'title' => <<<'HTML'
What Is A Parmo? | Northern Classic Explained
HTML,
        'description' => <<<'HTML'
A parmo is breaded chicken topped with bechamel sauce and cheese. Rack City Kitchen serves a halal version.
HTML,
        'body_class' => <<<'HTML'
info-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'what-is-a-parmo' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="What Is A Parmo? | Northern Classic Explained">
<meta property="og:description" content="A parmo is breaded chicken topped with bechamel sauce and cheese. Rack City Kitchen serves a halal version.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'what-is-a-parmo' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "What Is A Parmo",
                                "item":  "<?php echo esc_url( rackcity_url( 'what-is-a-parmo' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "What does parmo mean?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Short for chicken parmesan. In the north east of England, it is called a parmo."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is parmo halal?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Rack City Kitchen serves a fully halal version using approved halal ingredients."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "What is the difference between a parmo and chicken parmesan?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Parmo uses bechamel sauce. Chicken parmesan uses tomato sauce."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Do you deliver parmos in Blackburn?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm. Standard delivery charge Â£2. Minimum order Â£15."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.info-page .inner-editorial-shell {
      display: block !important;
    }

    body.info-page .doc-media-panel {
      display: none !important;
    }

    body.info-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.info-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.info-page .doc-content-flow > .doc-text:first-of-type {
      max-width: 860px !important;
    }

    body.info-page .info-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 58px;
      max-width: 100%;
    }

    body.info-page .info-panel .doc-heading {
      margin-top: 0 !important;
      max-width: 100% !important;
    }

    body.info-page .info-panel .doc-heading::before {
      display: none !important;
    }

    body.info-page .info-card-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 18px;
      margin-top: 22px;
      max-width: 100%;
    }

    body.info-page .info-card-grid .doc-text,
    body.info-page .info-card-grid .doc-feature-line {
      max-width: none !important;
      min-height: 140px;
      margin: 0 !important;
      padding: 24px 24px 24px 58px !important;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
      color: rgba(255,255,255,0.74) !important;
      position: relative;
    }

    body.info-page .info-card-grid .doc-text::before {
      content: '+';
      position: absolute;
      left: 24px;
      top: 22px;
      font-family: 'Bebas Neue', sans-serif;
      color: var(--white);
      font-size: 22px;
      line-height: 1;
    }

    body.info-page .info-panel > .doc-text,
    body.info-page .info-panel > .doc-feature-line {
      max-width: 860px !important;
    }

    body.info-page .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 980px) {
      body.info-page .info-card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 620px) {
      body.info-page .info-card-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
HTML,
    ],
    'what-is-a-smash-burger' => [
        'title' => <<<'HTML'
What Is A Smash Burger? | Definition &amp; Recipe
HTML,
        'description' => <<<'HTML'
A smash burger is a beef patty pressed thin on a hot grill. Crispy edges, juicy centre. Learn more.
HTML,
        'body_class' => <<<'HTML'
info-page
HTML,
        'head_extra' => <<<'HTML'
<link rel="canonical" href="<?php echo esc_url( rackcity_url( 'what-is-a-smash-burger' ) ); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="What Is A Smash Burger? | Definition &amp; Recipe">
<meta property="og:description" content="A smash burger is a beef patty pressed thin on a hot grill. Crispy edges, juicy centre. Learn more.">
<meta property="og:url" content="<?php echo esc_url( rackcity_url( 'what-is-a-smash-burger' ) ); ?>">
<meta property="og:site_name" content="Rack City Kitchen">
<meta name="robots" content="index, follow">

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Restaurant",
"name":"Rack City Kitchen",
"address":{
"@type":"PostalAddress",
"streetAddress":"36 Copy Nook",
"addressLocality":"Blackburn",
"addressRegion":"Lancashire",
"postalCode":"BB1 3AN",
"addressCountry":"GB"
},
"telephone":"01254 483472",
"email":"Info@rackcitykitchen.com",
"priceRange":"Â£",
"servesCuisine":["Halal","Smash Burger","Pizza","Fast Food"],
"openingHoursSpecification":[
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Monday","Wednesday","Thursday"],
"opens":"11:00",
"closes":"23:40"
},
{
"@type":"OpeningHoursSpecification",
"dayOfWeek":["Friday","Saturday","Sunday"],
"opens":"15:45",
"closes":"23:40"
}
],
"aggregateRating":{
"@type":"AggregateRating",
"ratingValue":"4.6",
"reviewCount":"327"
},
"hasDelivery":true,
"deliveryLeadTime":"PT45M",
"areaServed":{
"@type":"GeoCircle",
"geoMidpoint":{
"@type":"GeoCoordinates",
"latitude":53.7482,
"longitude":-2.4802
},
"geoRadius":"8047"
},
"sameAs":[]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "BreadcrumbList",
    "itemListElement":  [
                            {
                                "@type":  "ListItem",
                                "position":  1,
                                "name":  "Home",
                                "item":  "<?php echo esc_url( home_url( '/' ) ); ?>"
                            },
                            {
                                "@type":  "ListItem",
                                "position":  2,
                                "name":  "What Is A Smash Burger",
                                "item":  "<?php echo esc_url( rackcity_url( 'what-is-a-smash-burger' ) ); ?>"
                            }
                        ]
}
</script>

<script type="application/ld+json">
{
    "@context":  "https://schema.org",
    "@type":  "FAQPage",
    "mainEntity":  [
                       {
                           "@type":  "Question",
                           "name":  "What is a smash burger made of?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Ground beef (Angus or chuck), rolled into a ball and smashed on the grill."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Why is it called a smash burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Because you smash the beef ball onto the grill."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Who invented the smash burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Popularised by Smashburger and Shake Shack. The technique is older."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Is a smash burger better than a regular burger?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Many prefer the crispy edges and higher crustâ€‘toâ€‘centre ratio."
                                              }
                       },
                       {
                           "@type":  "Question",
                           "name":  "Can I make smash burgers at home?",
                           "acceptedAnswer":  {
                                                  "@type":  "Answer",
                                                  "text":  "Yes. Use a hot cast iron pan. Smash hard with a spatula. Cook 60â€‘90 seconds per side."
                                              }
                       }
                   ]
}
</script>


  <style>
    body.info-page .inner-editorial-shell {
      display: block !important;
    }

    body.info-page .doc-media-panel {
      display: none !important;
    }

    body.info-page .doc-content-flow {
      width: 100% !important;
      max-width: 1180px !important;
      margin: 0 auto !important;
      padding-top: 0 !important;
    }

    body.info-page .doc-page-heading {
      max-width: 980px !important;
    }

    body.info-page .doc-content-flow > .doc-text:first-of-type {
      max-width: 860px !important;
    }

    body.info-page .info-panel {
      padding-top: 28px;
      border-top: 1px solid currentColor;
      margin-top: 58px;
      max-width: 100%;
    }

    body.info-page .info-panel .doc-heading {
      margin-top: 0 !important;
      max-width: 100% !important;
    }

    body.info-page .info-panel .doc-heading::before {
      display: none !important;
    }

    body.info-page .info-card-grid,
    body.info-page .info-comparison-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 18px;
      margin-top: 22px;
      max-width: 100%;
    }

    body.info-page .info-card-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    body.info-page .info-card-grid .doc-text,
    body.info-page .info-card-grid .doc-feature-line,
    body.info-page .info-comparison-grid .doc-text {
      max-width: none !important;
      min-height: 130px;
      margin: 0 !important;
      padding: 24px 24px 24px 58px !important;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      background: rgba(255,255,255,0.045);
      box-shadow: 0 18px 55px rgba(0,0,0,.2);
      color: rgba(255,255,255,0.74) !important;
      position: relative;
    }

    body.info-page .info-card-grid .doc-feature-line {
      grid-column: 1 / -1;
    }

    body.info-page .info-card-grid .doc-text::before,
    body.info-page .info-comparison-grid .doc-text::before {
      content: '+';
      position: absolute;
      left: 24px;
      top: 22px;
      font-family: 'Bebas Neue', sans-serif;
      color: var(--white);
      font-size: 22px;
      line-height: 1;
    }

    body.info-page .info-panel > .doc-text,
    body.info-page .info-panel > .doc-feature-line {
      max-width: 860px !important;
    }

    body.info-page .doc-faq-item {
      max-width: 100% !important;
    }

    @media (max-width: 980px) {
      body.info-page .info-card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 620px) {
      body.info-page .info-card-grid,
      body.info-page .info-comparison-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
HTML,
    ],
];