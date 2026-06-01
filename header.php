<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
if ( ! empty( $GLOBALS['rackcity_head_extra'] ) ) {
    echo rackcity_prepare_head_markup( $GLOBALS['rackcity_head_extra'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
wp_head();
?>
</head>
<body <?php body_class( empty( $GLOBALS['rackcity_body_class'] ) ? '' : $GLOBALS['rackcity_body_class'] ); ?>>
<?php wp_body_open(); ?>
<div class="nav-overlay" id="navOverlay">
<?php
rackcity_render_nav_menu(
    'rackcity_overlay',
    'nav-overlay-links',
    [
        [ 'path' => '', 'label' => 'Home' ],
        [ 'path' => 'menu', 'label' => 'Menu' ],
        [ 'path' => 'smash-burgers-blackburn', 'label' => 'Smash Burgers' ],
        [ 'path' => 'halal-food-blackburn', 'label' => 'Halal Food' ],
        [ 'path' => 'delivery-areas', 'label' => 'Delivery Areas' ],
        [ 'path' => 'franchise', 'label' => 'Franchise' ],
        [ 'path' => 'about', 'label' => 'About' ],
        [ 'path' => 'contact', 'label' => 'Contact' ],
    ]
);
?>
  <a href="<?php echo esc_url( rackcity_url( 'order' ) ); ?>" class="nav-overlay-order">Order Now &rarr;</a>
</div>

<nav id="navbar">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
    <span class="brand">RACK CITY</span>
    <span class="sub">Kitchen</span>
  </a>
<?php
rackcity_render_nav_menu(
    'rackcity_primary',
    'nav-links',
    [
        [ 'path' => '', 'label' => 'Home' ],
        [ 'path' => 'menu', 'label' => 'Menu' ],
        [ 'path' => 'smash-burgers-blackburn', 'label' => 'Smash Burgers' ],
        [ 'path' => 'halal-food-blackburn', 'label' => 'Halal Food' ],
        [ 'path' => 'parmasans-blackburn', 'label' => 'Parmasans' ],
        [ 'path' => 'delivery-areas', 'label' => 'Delivery' ],
        [ 'path' => 'franchise', 'label' => 'Franchise' ],
        [ 'path' => 'contact', 'label' => 'Contact' ],
        [ 'path' => 'order', 'label' => 'Order Online', 'class' => 'nav-order-btn' ],
    ]
);
?>
  <button class="nav-hamburger" id="hamburger" aria-label="Open menu">
    <span></span><span></span><span></span>
  </button>
</nav>
