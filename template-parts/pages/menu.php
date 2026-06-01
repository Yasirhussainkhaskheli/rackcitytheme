<!-- MAIN CONTENT -->
<section class="hero" id="hero" aria-label="Menu">
  <div class="hero-bg u-style-8" id="heroBg" role="img" aria-label="Menu"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-left">
      <div class="hero-eyebrow">Rack City Kitchen menu</div>
      <h1 class="hero-title">
        <span class="line"><span class="line-inner">Rack City Kitchen Full Menu - Blackburn</span></span>
      </h1>
      <p class="hero-sub">Full menu at Rack City Kitchen Blackburn. Halal smash burgers, pizzas, parmasans, wraps, peri chicken and more. £2 delivery. Order online.</p>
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
$menu_categories = rackcity_get_menu_categories();
$is_woocommerce_ready = rackcity_is_woocommerce_ready();
?>

<section class="menu-feature inner-editorial full-menu-page u-style-9" aria-label="Menu content">
  <div class="inner-editorial-shell u-style-10">
    <aside class="doc-media-panel reveal" aria-hidden="true">
      <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=1200&q=85" alt="" loading="lazy">
      <div class="doc-media-label">Menu</div>
    </aside>
    <div class="doc-content-flow">
      <h2 class="doc-page-heading reveal u-style-11">Rack City Kitchen Full Menu - Blackburn</h2>
      <p class="doc-text reveal u-style-12">Browse our complete menu of halal smash burgers, pizzas, parmasans, wraps, peri chicken and more. Order online for delivery or collection. £2 delivery, minimum order £15.</p>

      <?php if ( $is_woocommerce_ready && ! empty( $menu_categories ) ) : ?>
        <?php foreach ( $menu_categories as $category_data ) : ?>
          <?php
          $term     = $category_data['term'];
          $section  = $category_data['config'];
          $products = rackcity_get_menu_products_by_category( $term->term_id );

          if ( empty( $products ) ) {
              continue;
          }
          ?>
          <h2 class="doc-heading reveal u-style-13"><?php echo esc_html( $section['label'] ); ?></h2>
          <?php if ( ! empty( $section['note'] ) ) : ?>
            <aside class="doc-callout reveal">
              <span class="doc-callout-kicker">Note</span>
              <p><?php echo esc_html( $section['note'] ); ?></p>
            </aside>
          <?php endif; ?>
          <div class="doc-item-grid" aria-label="<?php echo esc_attr( $section['label'] ); ?>">
            <?php foreach ( $products as $product ) : ?>
              <a class="doc-item-card doc-item-card-link reveal" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
                <img src="<?php echo esc_url( rackcity_get_product_card_image_url( $product ) ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
                <div class="doc-item-body">
                  <div class="doc-item-top">
                    <h3><?php echo esc_html( rackcity_fix_encoding( $product->get_name() ) ); ?></h3>
                    <span class="doc-item-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
                  </div>
                  <p><?php echo esc_html( rackcity_fix_encoding( rackcity_get_product_summary_text( $product ) ) ); ?></p>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
          <?php if ( ! empty( $section['note_after'] ) ) : ?>
            <aside class="doc-callout reveal">
              <span class="doc-callout-kicker">Note</span>
              <p><?php echo esc_html( $section['note_after'] ); ?></p>
            </aside>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php else : ?>
        <aside class="doc-callout reveal">
          <span class="doc-callout-kicker">Menu</span>
          <p>WooCommerce products are not available yet. Add products and assign them to the Rack City product categories to populate this page automatically.</p>
        </aside>
      <?php endif; ?>

      <aside class="doc-callout reveal">
        <span class="doc-callout-kicker">Allergen Information</span>
        <p>Allergen information available on request. Prices and availability subject to change. Delivery £2, minimum order £15.</p>
      </aside>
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
