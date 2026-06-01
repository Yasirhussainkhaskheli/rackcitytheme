<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$slug = '';
if ( is_page() ) {
    $slug = get_post_field( 'post_name', get_queried_object_id() );
}

if ( $slug && rackcity_render_static_page( $slug ) ) {
    return;
}

get_header();

while ( have_posts() ) {
    the_post();
    the_content();
}

get_footer();