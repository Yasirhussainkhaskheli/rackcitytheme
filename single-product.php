<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    $product = wc_get_product( get_the_ID() );

    if ( ! $product ) {
        continue;
    }

    $image_url   = rackcity_get_product_card_image_url( $product );
    $terms       = get_the_terms( $product->get_id(), 'product_cat' );
    $primary_cat = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? rackcity_fix_encoding( $terms[0]->name ) : 'Menu Item';
    $summary     = rackcity_fix_encoding( rackcity_get_product_summary_text( $product ) );
    ?>
    <section class="hero single-product-hero" aria-label="<?php echo esc_attr( rackcity_fix_encoding( $product->get_name() ) ); ?>">
      <div class="hero-bg single-product-hero-bg" style="background-image:url('<?php echo esc_url( $image_url ); ?>');" role="img" aria-label="<?php echo esc_attr( rackcity_fix_encoding( $product->get_name() ) ); ?>"></div>
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <div class="hero-left">
          <div class="hero-eyebrow"><?php echo esc_html( $primary_cat ); ?></div>
          <h1 class="hero-title">
            <span class="line"><span class="line-inner"><?php echo esc_html( rackcity_fix_encoding( $product->get_name() ) ); ?></span></span>
          </h1>
          <p class="hero-sub"><?php echo esc_html( $summary ); ?></p>
          <div class="hero-btns">
            <a href="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>" class="btn-outline">Back To Menu &larr;</a>
          </div>
        </div>
        <div class="hero-right">
          <div class="trust-badge"><div class="trust-icon">&#163;</div><div class="trust-text"><div class="t-label"><?php echo wp_kses_post( $product->get_price_html() ); ?></div><div class="t-detail">Current product price</div></div></div>
          <?php if ( $product->is_in_stock() ) : ?>
            <div class="trust-badge"><div class="trust-icon">&#10003;</div><div class="trust-text"><div class="t-label">In Stock</div><div class="t-detail">Available to order</div></div></div>
          <?php endif; ?>
          <div class="trust-badge"><div class="trust-icon">&#128293;</div><div class="trust-text"><div class="t-label">Fresh Daily</div><div class="t-detail">Prepared to order</div></div></div>
        </div>
      </div>
    </section>

    <section class="single-product-detail" aria-label="Product details">
      <div class="single-product-grid">
        <div class="single-product-media reveal-left">
          <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( rackcity_fix_encoding( $product->get_name() ) ); ?>" loading="eager">
        </div>
        <div class="single-product-copy reveal-right">
          <div class="section-tag">Product Details</div>
          <h2 class="doc-heading single-product-heading"><?php echo esc_html( rackcity_fix_encoding( $product->get_name() ) ); ?></h2>
          <div class="single-product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
          <p class="single-product-summary"><?php echo esc_html( $summary ); ?></p>
          <?php if ( $product->get_description() ) : ?>
            <div class="single-product-description">
              <?php echo wpautop( wp_kses_post( $product->get_description() ) ); ?>
            </div>
          <?php endif; ?>
          <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
            <div class="single-product-cats">
              <?php foreach ( $terms as $term ) : ?>
                <span class="single-product-cat"><?php echo esc_html( rackcity_fix_encoding( $term->name ) ); ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <div class="hero-btns single-product-actions">
            <a href="<?php echo esc_url( rackcity_url( 'menu' ) ); ?>" class="btn-primary">Browse Full Menu &rarr;</a>
            <a href="<?php echo esc_url( rackcity_url( 'order' ) ); ?>" class="btn-outline">Order Online</a>
          </div>
        </div>
      </div>
    </section>
    <?php
endwhile;

get_footer();
