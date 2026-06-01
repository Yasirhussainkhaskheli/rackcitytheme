<!-- MAIN CONTENT -->
<section class="hero" id="hero" aria-label="Smash Burgers Blackburn">
  <div class="hero-bg u-style-8" id="heroBg" role="img" aria-label="Smash Burgers Blackburn"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-left">
      <div class="hero-eyebrow">smash burgers Blackburn</div>
      <h1 class="hero-title">
        <span class="line"><span class="line-inner">Smash Burgers Blackburn - Halal Angus Beef</span></span>
      </h1>
      <p class="hero-sub">Smash burgers made fresh with halal Angus beef. Delivered across Blackburn area. 4.6★ Google rating. £2 delivery.</p>
      <div class="hero-btns">
        <a href="<?php echo esc_url( rackcity_url( 'order' ) ); ?>" class="btn-primary">Order Online &rarr;</a>
        <a href="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>" class="btn-outline">View Full Menu &darr;</a>
      </div>
    </div>
    <div class="hero-right">
      <div class="trust-badge"><div class="trust-icon">&#11088;</div><div class="trust-text"><div class="t-label">4.6 Star Rating</div><div class="t-detail">327 verified Google reviews</div></div></div>
      <div class="trust-badge"><div class="trust-icon">&#10003;</div><div class="trust-text"><div class="t-label">100% Halal Certified</div><div class="t-detail">All meat from approved suppliers</div></div></div>
      <div class="trust-badge"><div class="trust-icon">&#128666;</div><div class="trust-text"><div class="t-label">£2 Delivery</div><div class="t-detail">Minimum order £15</div></div></div>
      <div class="trust-badge"><div class="trust-icon">&#128293;</div><div class="trust-text"><div class="t-label">Fresh Daily</div><div class="t-detail">Made to order in Blackburn</div></div></div>
    </div>
  </div>
  <div class="hero-scroll"><div class="scroll-line"></div>Scroll to explore</div>
</section>

<div class="ticker" aria-hidden="true">
  <div class="ticker-track">
    <span class="ticker-item"><span class="ticker-dot"></span> Halal Smash Burgers</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Stir Fry Donner</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Crispy Chicken Burgers</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Loaded Fries</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Fresh Dough Pizzas</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Parmasans</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Late Night Takeaway</span>
    <span class="ticker-item"><span class="ticker-dot"></span> 36 Copy Nook, Blackburn</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Halal Smash Burgers</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Stir Fry Donner</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Crispy Chicken Burgers</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Loaded Fries</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Fresh Dough Pizzas</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Parmasans</span>
    <span class="ticker-item"><span class="ticker-dot"></span> Late Night Takeaway</span>
    <span class="ticker-item"><span class="ticker-dot"></span> 36 Copy Nook, Blackburn</span>
  </div>
</div>

<?php
$burger_category = get_term_by( 'slug', 'the-burgers', 'product_cat' );
$burger_products = $burger_category ? rackcity_get_menu_products_by_category( $burger_category->term_id ) : [];
?>

<section class="menu-feature inner-editorial u-style-9" aria-label="Smash Burgers Blackburn content">
  <div class="inner-editorial-shell u-style-10">
    <aside class="doc-media-panel reveal" aria-hidden="true">
      <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=1200&q=85" alt="" loading="lazy">
      <div class="doc-media-label">Smash Burgers Blackburn</div>
    </aside>
    <div class="doc-content-flow">
      <h2 class="doc-page-heading reveal u-style-11">Smash Burgers Blackburn - Halal Angus Beef</h2>
      <p class="doc-text reveal u-style-12">A smash burger is a beef patty pressed thin on a hot grill. The pressure creates a crispy, caramelised crust. The centre stays juicy. Rack City Kitchen makes every smash burger with 100% halal Angus beef. No frozen patties. No shortcuts.</p>
      <aside class="doc-callout reveal">
        <span class="doc-callout-kicker">Note</span>
        <p>ALL BURGERS COME WITH FRIES AND A DRINK. The drink shown in every image is Rubicon Sparkling Mango can.</p>
      </aside>

      <?php if ( ! empty( $burger_products ) ) : ?>
        <?php rackcity_render_product_card_grid( $burger_products, 'Burgers' ); ?>
      <?php else : ?>
        <aside class="doc-callout reveal">
          <span class="doc-callout-kicker">Menu</span>
          <p>Burger products are not available yet. Assign WooCommerce products to the The Burgers category to populate this section automatically.</p>
        </aside>
      <?php endif; ?>

      <aside class="doc-callout reveal">
        <span class="doc-callout-kicker">Note</span>
        <p>Add extras: Extra cheese, jalapenos, extra patty.</p>
      </aside>

      <div class="smash-content-panels">
        <section class="smash-panel smash-why-section" aria-labelledby="smash-why-heading">
          <h2 class="doc-heading reveal u-style-13" id="smash-why-heading">Why Our Smash Burgers Are Different</h2>
          <div class="smash-feature-grid">
            <p class="doc-feature-line reveal">100% halal Angus beef - no filler.</p>
            <p class="doc-feature-line reveal">Smashed to order - never pre-formed.</p>
            <p class="doc-feature-line reveal">In-house sauce - made fresh daily.</p>
            <p class="doc-feature-line reveal">Toasted brioche bun - soft, buttery, holds everything.</p>
          </div>
        </section>
        <section class="smash-panel smash-review-section" aria-labelledby="smash-review-heading">
          <h2 class="doc-heading reveal u-style-13" id="smash-review-heading">Customer Review</h2>
          <article class="doc-review-card reveal">
            <div class="doc-review-stars" aria-hidden="true">5/5 REVIEW</div>
            <p>"One of the best smash burgers I've had. Perfectly smashed with crispy edges." - Shizzy Shiz (Google)</p>
          </article>
        </section>
        <section class="smash-panel smash-order-section" aria-labelledby="smash-order-heading">
          <h2 class="doc-heading reveal u-style-13" id="smash-order-heading">How to Order</h2>
          <p class="doc-text reveal u-style-12">Order online for delivery or free collection. We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm. Standard delivery charge <span class="smash-order-highlight"><span>£2.</span><span>Minimum order £15.</span></span></p>
        </section>
      </div>

      <h2 class="doc-heading reveal u-style-13">Frequently Asked Questions</h2>
      <article class="faq-item doc-faq-item reveal">
        <button class="faq-question" type="button" aria-expanded="false">
          <span>What is a smash burger?</span>
          <span class="faq-icon" aria-hidden="true">+</span>
        </button>
        <div class="faq-answer">
          <p>A smash burger is pressed thin on a hot grill for crispy edges.</p>
        </div>
      </article>
      <article class="faq-item doc-faq-item reveal">
        <button class="faq-question" type="button" aria-expanded="false">
          <span>Are your smash burgers halal?</span>
          <span class="faq-icon" aria-hidden="true">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes. 100% halal Angus beef.</p>
        </div>
      </article>
      <article class="faq-item doc-faq-item reveal">
        <button class="faq-question" type="button" aria-expanded="false">
          <span>Do you deliver to Accrington?</span>
          <span class="faq-icon" aria-hidden="true">+</span>
        </button>
        <div class="faq-answer">
          <p>We deliver across Blackburn and selected surrounding areas. Enter your postcode at checkout to confirm.</p>
        </div>
      </article>
      <article class="faq-item doc-faq-item reveal">
        <button class="faq-question" type="button" aria-expanded="false">
          <span>Can I get a double smash burger?</span>
          <span class="faq-icon" aria-hidden="true">+</span>
        </button>
        <div class="faq-answer">
          <p>Yes - OG Smash has two patties. BigBoy has four.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="cta-band" aria-label="Order call to action">
  <div class="cta-band-inner">
    <div class="cta-band-left reveal-left">
      <div class="section-tag">Ready to Order?</div>
      <h2 class="cta-band-title">HUNGRY?<br>ORDER<br>NOW.</h2>
    </div>
    <div class="cta-band-right reveal-right">
      <p>Fresh halal burgers delivered to your door across Blackburn and surrounding areas. £2 delivery. Minimum order £15.</p>
      <div class="cta-band-btns">
        <a href="<?php echo esc_url( rackcity_url( 'order' ) ); ?>" class="btn-black">Order Online &rarr;</a>
        <a href="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>" class="btn-black-outline">View Full Menu</a>
      </div>
    </div>
  </div>
</section>
