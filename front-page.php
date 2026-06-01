<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! rackcity_render_static_page( 'home' ) ) {
    get_header();
    while ( have_posts() ) {
        the_post();
        the_content();
    }
    get_footer();
}