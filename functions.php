<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'RACKCITY_CHILD_VERSION', '1.0.0' );

function rackcity_get_page_configs() {
    static $configs = null;

    if ( null === $configs ) {
        $configs = require get_stylesheet_directory() . '/inc/page-config.php';
    }

    return $configs;
}

function rackcity_get_page_config( $slug ) {
    $configs = rackcity_get_page_configs();
    return isset( $configs[ $slug ] ) ? $configs[ $slug ] : null;
}

function rackcity_text_needs_encoding_fix( $text ) {
    if ( ! is_string( $text ) || '' === $text ) {
        return false;
    }

    return (bool) preg_match( '/(?:Ã.|Â.|â.|ðŸ|Ëœ|€¦|¢)/u', $text );
}

function rackcity_fix_encoding( $value ) {
    if ( is_array( $value ) ) {
        foreach ( $value as $key => $item ) {
            $value[ $key ] = rackcity_fix_encoding( $item );
        }

        return $value;
    }

    if ( ! is_string( $value ) || '' === $value || ! rackcity_text_needs_encoding_fix( $value ) ) {
        return $value;
    }

    $fixed = $value;

    for ( $i = 0; $i < 3; $i++ ) {
        if ( ! rackcity_text_needs_encoding_fix( $fixed ) ) {
            break;
        }

        $candidate = @mb_convert_encoding( $fixed, 'Windows-1252', 'UTF-8' );
        if ( ! is_string( $candidate ) || '' === $candidate || $candidate === $fixed ) {
            break;
        }

        $fixed = $candidate;
    }

    return $fixed;
}

function rackcity_asset_url( $path = '' ) {
    $path = ltrim( $path, '/' );
    return get_stylesheet_directory_uri() . '/assets/' . $path;
}

function rackcity_url( $path = '' ) {
    $path = trim( $path, '/' );

    if ( '' === $path ) {
        return home_url( '/' );
    }

    return home_url( '/' . $path . '/' );
}

function rackcity_prepare_head_markup( $markup ) {
    $prepared = str_replace(
        "<?php echo esc_url( home_url( '/' ) ); ?>",
        esc_url( home_url( '/' ) ),
        $markup
    );

    $prepared = preg_replace_callback(
        "/<\\?php echo esc_url\\( rackcity_url\\( '([^']+)' \\) \\); \\?>/",
        static function ( $matches ) {
            return esc_url( rackcity_url( $matches[1] ) );
        },
        $prepared
    );

    return rackcity_fix_encoding( $prepared );
}

function rackcity_get_current_static_slug() {
    if ( is_front_page() ) {
        return 'home';
    }

    if ( is_page() ) {
        $slug = get_post_field( 'post_name', get_queried_object_id() );
        return rackcity_get_page_config( $slug ) ? $slug : '';
    }

    return '';
}

function rackcity_theme_setup() {
    register_nav_menus(
        [
            'rackcity_primary' => __( 'Rack City Primary Menu', 'rackcity-child' ),
            'rackcity_overlay' => __( 'Rack City Mobile Overlay Menu', 'rackcity-child' ),
        ]
    );
}
add_action( 'after_setup_theme', 'rackcity_theme_setup', 20 );

function rackcity_enqueue_assets() {
    wp_enqueue_style(
        'rackcity-google-fonts',
        'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Barlow+Condensed:wght@300;400;500;600;700;800;900&family=DM+Serif+Display:ital@0;1&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'rackcity-child-style',
        get_stylesheet_uri(),
        [],
        RACKCITY_CHILD_VERSION
    );

    wp_enqueue_style(
        'rackcity-site-style',
        rackcity_asset_url( 'css/site.css' ),
        [ 'rackcity-google-fonts', 'rackcity-child-style' ],
        filemtime( get_stylesheet_directory() . '/assets/css/site.css' )
    );

    wp_enqueue_script(
        'rackcity-site-script',
        rackcity_asset_url( 'js/site.js' ),
        [],
        filemtime( get_stylesheet_directory() . '/assets/js/site.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'rackcity_enqueue_assets', 20 );

function rackcity_disable_parent_frontend_styles() {
    wp_dequeue_style( 'hello-elementor' );
    wp_dequeue_style( 'hello-elementor-theme-style' );
    wp_dequeue_style( 'hello-elementor-header-footer' );
}
add_action( 'wp_enqueue_scripts', 'rackcity_disable_parent_frontend_styles', 100 );

function rackcity_menu_link_attributes( $atts, $item ) {
    if ( empty( $item->classes ) || ! is_array( $item->classes ) ) {
        return $atts;
    }

    $link_classes = [];
    foreach ( $item->classes as $class_name ) {
        if ( 0 === strpos( $class_name, 'nav-' ) ) {
            $link_classes[] = $class_name;
        }
    }

    if ( ! empty( $link_classes ) ) {
        $existing = isset( $atts['class'] ) ? $atts['class'] . ' ' : '';
        $atts['class'] = trim( $existing . implode( ' ', $link_classes ) );
    }

    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'rackcity_menu_link_attributes', 10, 2 );

function rackcity_render_nav_menu( $location, $class_name, $fallback_items ) {
    if ( has_nav_menu( $location ) ) {
        wp_nav_menu(
            [
                'theme_location' => $location,
                'container' => false,
                'menu_class' => $class_name,
                'fallback_cb' => false,
            ]
        );
        return;
    }

    echo '<ul class="' . esc_attr( $class_name ) . '">';
    foreach ( $fallback_items as $item ) {
        $item_class = empty( $item['class'] ) ? '' : ' class="' . esc_attr( $item['class'] ) . '"';
        echo '<li><a href="' . esc_url( rackcity_url( $item['path'] ) ) . '"' . $item_class . '>' . esc_html( $item['label'] ) . '</a></li>';
    }
    echo '</ul>';
}

function rackcity_is_woocommerce_ready() {
    return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' );
}

function rackcity_get_menu_category_config() {
    return [
        'the-burgers' => [
            'label' => 'The Burgers',
            'note'  => 'ALL BURGERS COME WITH FRIES AND A DRINK. The drink shown in every image is Rubicon Sparkling Mango can.',
        ],
        'pizzas' => [
            'label' => 'Pizzas',
            'note'  => 'ALL PIZZAS SERVED WITH A DRINK. Available in 9 inch and 12 inch.',
        ],
        'boxes' => [
            'label' => 'Boxes',
            'note'  => 'ALL BOXES (EXCLUDING GYMERS BOX) COME WITH A SLICE OF CHEESY GARLIC PIZZA AND A DRINK.',
        ],
        'parmasans' => [
            'label' => 'Parmasans',
            'note'  => 'ALL PARMASANS SERVED WITH FRIED CHICKEN, SALAD, CREAMY CABBAGE, SKIN ON FRIES AND A DRINK.',
        ],
        'donners' => [
            'label' => 'Donners',
        ],
        'spice-bag' => [
            'label' => 'Spice Bag',
        ],
        'burritos' => [
            'label' => 'Burritos',
            'note'  => 'ALL BURRITOS SERVED WITH CHIPS AND A DRINK.',
        ],
        'wrap-meals' => [
            'label' => 'Wrap Meals',
            'note'  => 'ALL WRAP MEALS COME WITH FRIES AND DRINK.',
        ],
        'tenders' => [
            'label' => 'Tenders',
        ],
        'wings' => [
            'label' => 'Wings',
        ],
        'milkshakes' => [
            'label' => 'Milkshakes',
        ],
        'desserts' => [
            'label' => 'Desserts',
        ],
        'peri-chicken' => [
            'label'      => 'Peri Chicken',
            'note'       => 'ALL PERI ITEMS COME WITH GARLIC SAUCE.',
            'note_after' => 'Make it a meal upgrade (Peri Chicken): Add £3.50 for rice, chips, coleslaw, spicy sauce and a drink.',
        ],
        'cheese-pulls' => [
            'label' => 'Cheese Pulls',
        ],
        'special-offers' => [
            'label' => 'Special Offers',
            'note'  => 'Option to change items in shop.',
        ],
    ];
}

function rackcity_get_menu_categories() {
    if ( ! rackcity_is_woocommerce_ready() ) {
        return [];
    }

    $config = rackcity_get_menu_category_config();
    $terms  = get_terms(
        [
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'slug'       => array_keys( $config ),
        ]
    );

    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return [];
    }

    $terms_by_slug = [];
    foreach ( $terms as $term ) {
        $terms_by_slug[ $term->slug ] = $term;
    }

    $ordered = [];
    foreach ( $config as $slug => $section ) {
        if ( isset( $terms_by_slug[ $slug ] ) ) {
            $ordered[] = [
                'term' => $terms_by_slug[ $slug ],
                'config' => $section,
            ];
        }
    }

    return $ordered;
}

function rackcity_get_menu_products_by_category( $term_id ) {
    if ( ! rackcity_is_woocommerce_ready() ) {
        return [];
    }

    $term = get_term( $term_id, 'product_cat' );
    if ( ! $term || is_wp_error( $term ) ) {
        return [];
    }

    return wc_get_products(
        [
            'status'   => 'publish',
            'limit'    => -1,
            'orderby'  => 'menu_order',
            'order'    => 'ASC',
            'category' => [ $term->slug ],
        ]
    );
}

function rackcity_get_product_card_image_url( $product ) {
    $image_id = $product->get_image_id();
    if ( $image_id ) {
        $image_url = wp_get_attachment_image_url( $image_id, 'large' );
        if ( $image_url ) {
            return $image_url;
        }
    }

    return rackcity_asset_url( 'images/logo.jpeg' );
}

function rackcity_get_product_summary_text( $product ) {
    $summary = $product->get_short_description();
    if ( '' === trim( wp_strip_all_tags( $summary ) ) ) {
        $summary = $product->get_description();
    }

    $summary = trim( wp_strip_all_tags( $summary ) );
    return '' !== $summary ? $summary : 'Tap to view product details.';
}

function rackcity_render_product_card_grid( $products, $aria_label = 'Products' ) {
    if ( empty( $products ) ) {
        return;
    }

    echo '<div class="doc-item-grid" aria-label="' . esc_attr( $aria_label ) . '">';
    foreach ( $products as $product ) {
        echo '<a class="doc-item-card doc-item-card-link reveal" href="' . esc_url( get_permalink( $product->get_id() ) ) . '">';
        echo '<img src="' . esc_url( rackcity_get_product_card_image_url( $product ) ) . '" alt="' . esc_attr( rackcity_fix_encoding( $product->get_name() ) ) . '" loading="lazy">';
        echo '<div class="doc-item-body">';
        echo '<div class="doc-item-top">';
        echo '<h3>' . esc_html( rackcity_fix_encoding( $product->get_name() ) ) . '</h3>';
        echo '<span class="doc-item-price">' . wp_kses_post( $product->get_price_html() ) . '</span>';
        echo '</div>';
        echo '<p>' . esc_html( rackcity_fix_encoding( rackcity_get_product_summary_text( $product ) ) ) . '</p>';
        echo '</div>';
        echo '</a>';
    }
    echo '</div>';
}

function rackcity_get_products_by_names( $names ) {
    if ( ! rackcity_is_woocommerce_ready() || empty( $names ) ) {
        return [];
    }

    $products = [];

    foreach ( $names as $name ) {
        $matched = wc_get_products(
            [
                'status' => 'publish',
                'limit'  => 1,
                'name'   => $name,
            ]
        );

        if ( ! empty( $matched ) ) {
            $products[] = $matched[0];
        }
    }

    return $products;
}

function rackcity_create_pages_and_menus() {
    $pages = [
        'home' => [
            'title' => <<<'HTML'
Home
HTML,
            'slug' => 'home',
            'excerpt' => <<<'HTML'
Halal smash burgers, loaded fries and parmasans in Blackburn. Â£2 delivery. 4.6â˜… Google rating (327 reviews). Order online.
HTML,
        ],
        'about' => [
            'title' => <<<'HTML'
About Rack City Kitchen
HTML,
            'slug' => 'about',
            'excerpt' => <<<'HTML'
Rack City Kitchen was built to change fast food in Blackburn. Fresh halal ingredients, bold flavours. 4.6â˜… rating.
HTML,
        ],
        'burger-delivery-blackburn' => [
            'title' => <<<'HTML'
Burger Delivery Blackburn
HTML,
            'slug' => 'burger-delivery-blackburn',
            'excerpt' => <<<'HTML'
Smash burgers, chicken burgers and parmasans delivered. Â£2 delivery. 4.6â˜… rating. Minimum order Â£15.
HTML,
        ],
        'chicken-burgers-blackburn' => [
            'title' => <<<'HTML'
Chicken Burgers Blackburn
HTML,
            'slug' => 'chicken-burgers-blackburn',
            'excerpt' => <<<'HTML'
Buttermilk chicken burgers, spicy or classic. Made fresh. 4.6â˜… Google rating. Â£2 delivery. Order online.
HTML,
        ],
        'contact' => [
            'title' => <<<'HTML'
Contact Rack City Kitchen
HTML,
            'slug' => 'contact',
            'excerpt' => <<<'HTML'
Call 01254 483472 or visit 36 Copy Nook, Blackburn. Open for delivery and collection. 4.6â˜… rating.
HTML,
        ],
        'delivery-areas' => [
            'title' => <<<'HTML'
Burger Delivery Accrington, Darwen, Rishton
HTML,
            'slug' => 'delivery-areas',
            'excerpt' => <<<'HTML'
We deliver halal smash burgers to Accrington, Darwen, Rishton, Great Harwood and Oswaldtwistle. Check your postcode.
HTML,
        ],
        'faq' => [
            'title' => <<<'HTML'
Rack City Kitchen FAQ
HTML,
            'slug' => 'faq',
            'excerpt' => <<<'HTML'
Answers to common questions about Rack City Kitchen. Delivery, halal, menu, franchise. 4.6â˜… rating.
HTML,
        ],
        'franchise' => [
            'title' => <<<'HTML'
Rack City Kitchen Franchise
HTML,
            'slug' => 'franchise',
            'excerpt' => <<<'HTML'
Join the Rack City Kitchen franchise. Premium halal smash burger brand. Selectively exploring opportunities. Enquire now.
HTML,
        ],
        'halal-food-blackburn' => [
            'title' => <<<'HTML'
Halal Food Blackburn
HTML,
            'slug' => 'halal-food-blackburn',
            'excerpt' => <<<'HTML'
100% halal smash burgers, chicken burgers and parmasans. 4.6â˜… Google rating. Â£2 delivery. Order online.
HTML,
        ],
        'late-night-takeaway-blackburn' => [
            'title' => <<<'HTML'
Late Night Takeaway Blackburn
HTML,
            'slug' => 'late-night-takeaway-blackburn',
            'excerpt' => <<<'HTML'
Late night burgers, loaded fries and parmasans. Open Thursdayâ€“Monday until 23:40. 4.6â˜… rating. Order online.
HTML,
        ],
        'loaded-fries-blackburn' => [
            'title' => <<<'HTML'
Loaded Fries Blackburn
HTML,
            'slug' => 'loaded-fries-blackburn',
            'excerpt' => <<<'HTML'
Donner on chips and spice bag in Blackburn. Â£2 delivery. 4.6â˜… Google rating. Order online.
HTML,
        ],
        'menu' => [
            'title' => <<<'HTML'
Full Menu
HTML,
            'slug' => 'menu',
            'excerpt' => <<<'HTML'
Full menu at Rack City Kitchen Blackburn. Halal smash burgers, pizzas, parmasans, wraps, peri chicken and more. Â£2 delivery. Order online.
HTML,
        ],
        'parmasans-blackburn' => [
            'title' => <<<'HTML'
Parmasans Blackburn
HTML,
            'slug' => 'parmasans-blackburn',
            'excerpt' => <<<'HTML'
Halal chicken parmasans with stir fry donner, pepperoni or peri peri. 4.6â˜… Google rating. Â£2 delivery. Order online.
HTML,
        ],
        'pizza-blackburn' => [
            'title' => <<<'HTML'
Pizza Blackburn
HTML,
            'slug' => 'pizza-blackburn',
            'excerpt' => <<<'HTML'
Fresh dough pizzas with halal toppings. 11 options, 9â€³ and 12â€³. Â£2 delivery. 4.6â˜… Google rating. Order online.
HTML,
        ],
        'smash-burgers-blackburn' => [
            'title' => <<<'HTML'
Smash Burgers Blackburn
HTML,
            'slug' => 'smash-burgers-blackburn',
            'excerpt' => <<<'HTML'
Smash burgers made fresh with halal Angus beef. Delivered across Blackburn area. 4.6â˜… Google rating. Â£2 delivery.
HTML,
        ],
        'stir-fry-donner-blackburn' => [
            'title' => <<<'HTML'
Stir Fry Donner Blackburn
HTML,
            'slug' => 'stir-fry-donner-blackburn',
            'excerpt' => <<<'HTML'
Homemade stir fry donner with peppers and onions. Donner on chips, in pitta, or portion. 4.6â˜… rating. Â£2 delivery.
HTML,
        ],
        'what-is-a-parmo' => [
            'title' => <<<'HTML'
What Is A Parmo?
HTML,
            'slug' => 'what-is-a-parmo',
            'excerpt' => <<<'HTML'
A parmo is breaded chicken topped with bechamel sauce and cheese. Rack City Kitchen serves a halal version.
HTML,
        ],
        'what-is-a-smash-burger' => [
            'title' => <<<'HTML'
What Is A Smash Burger?
HTML,
            'slug' => 'what-is-a-smash-burger',
            'excerpt' => <<<'HTML'
A smash burger is a beef patty pressed thin on a hot grill. Crispy edges, juicy centre. Learn more.
HTML,
        ],
    ];

    $page_ids = [];
    foreach ( $pages as $key => $page_data ) {
        $existing = get_page_by_path( $page_data['slug'] );
        if ( $existing instanceof WP_Post ) {
            $page_id = $existing->ID;
            wp_update_post(
                [
                    'ID' => $page_id,
                    'post_title' => $page_data['title'],
                    'post_excerpt' => wp_strip_all_tags( html_entity_decode( $page_data['excerpt'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ),
                ]
            );
        } else {
            $page_id = wp_insert_post(
                [
                    'post_type' => 'page',
                    'post_status' => 'publish',
                    'post_title' => $page_data['title'],
                    'post_name' => $page_data['slug'],
                    'post_excerpt' => wp_strip_all_tags( html_entity_decode( $page_data['excerpt'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ),
                ]
            );
        }

        if ( ! is_wp_error( $page_id ) ) {
            $page_ids[ $key ] = (int) $page_id;
        }
    }

    if ( isset( $page_ids['home'] ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $page_ids['home'] );
    }

    $menu_definitions = [
        'rackcity_primary' => [
            'label' => 'Rack City Primary',
            'items' => [
                [ 'type' => 'page', 'target' => 'home', 'label' => 'Home' ],
                [ 'type' => 'page', 'target' => 'menu', 'label' => 'Menu' ],
                [ 'type' => 'page', 'target' => 'smash-burgers-blackburn', 'label' => 'Smash Burgers' ],
                [ 'type' => 'page', 'target' => 'halal-food-blackburn', 'label' => 'Halal Food' ],
                [ 'type' => 'page', 'target' => 'parmasans-blackburn', 'label' => 'Parmasans' ],
                [ 'type' => 'page', 'target' => 'delivery-areas', 'label' => 'Delivery' ],
                [ 'type' => 'page', 'target' => 'franchise', 'label' => 'Franchise' ],
                [ 'type' => 'page', 'target' => 'contact', 'label' => 'Contact' ],
                [ 'type' => 'custom', 'url' => rackcity_url( 'order' ), 'label' => 'Order Online', 'classes' => [ 'nav-order-btn' ] ],
            ],
        ],
        'rackcity_overlay' => [
            'label' => 'Rack City Overlay',
            'items' => [
                [ 'type' => 'page', 'target' => 'home', 'label' => 'Home' ],
                [ 'type' => 'page', 'target' => 'menu', 'label' => 'Menu' ],
                [ 'type' => 'page', 'target' => 'smash-burgers-blackburn', 'label' => 'Smash Burgers' ],
                [ 'type' => 'page', 'target' => 'halal-food-blackburn', 'label' => 'Halal Food' ],
                [ 'type' => 'page', 'target' => 'delivery-areas', 'label' => 'Delivery Areas' ],
                [ 'type' => 'page', 'target' => 'franchise', 'label' => 'Franchise' ],
                [ 'type' => 'page', 'target' => 'about', 'label' => 'About' ],
                [ 'type' => 'page', 'target' => 'contact', 'label' => 'Contact' ],
            ],
        ],
    ];

    $menu_locations = get_theme_mod( 'nav_menu_locations', [] );

    foreach ( $menu_definitions as $location => $definition ) {
        $menu = wp_get_nav_menu_object( $definition['label'] );
        $menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $definition['label'] );

        if ( ! $menu_id || is_wp_error( $menu_id ) ) {
            continue;
        }

        $existing_items = wp_get_nav_menu_items( $menu_id );
        if ( ! empty( $existing_items ) ) {
            foreach ( $existing_items as $existing_item ) {
                wp_delete_post( $existing_item->ID, true );
            }
        }

        foreach ( $definition['items'] as $item ) {
            $item_args = [
                'menu-item-title' => $item['label'],
                'menu-item-status' => 'publish',
            ];

            if ( 'page' === $item['type'] && isset( $page_ids[ $item['target'] ] ) ) {
                $item_args['menu-item-object-id'] = $page_ids[ $item['target'] ];
                $item_args['menu-item-object'] = 'page';
                $item_args['menu-item-type'] = 'post_type';
            } elseif ( 'custom' === $item['type'] ) {
                $item_args['menu-item-type'] = 'custom';
                $item_args['menu-item-url'] = $item['url'];
            } else {
                continue;
            }

            if ( ! empty( $item['classes'] ) ) {
                $item_args['menu-item-classes'] = implode( ' ', $item['classes'] );
            }

            wp_update_nav_menu_item( $menu_id, 0, $item_args );
        }

        $menu_locations[ $location ] = $menu_id;
    }

    set_theme_mod( 'nav_menu_locations', $menu_locations );
}
add_action( 'after_switch_theme', 'rackcity_create_pages_and_menus' );

function rackcity_filter_document_title( $title ) {
    $slug = rackcity_get_current_static_slug();
    $config = $slug ? rackcity_get_page_config( $slug ) : null;

    if ( $config && ! empty( $config['title'] ) ) {
        return rackcity_fix_encoding( html_entity_decode( wp_strip_all_tags( $config['title'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
    }

    return $title;
}
add_filter( 'pre_get_document_title', 'rackcity_filter_document_title' );

function rackcity_render_static_page( $slug ) {
    $config = rackcity_get_page_config( $slug );
    $template_path = get_stylesheet_directory() . '/template-parts/pages/' . $slug . '.php';

    if ( ! $config || ! file_exists( $template_path ) ) {
        return false;
    }

    $GLOBALS['rackcity_body_class'] = $config['body_class'];
    $GLOBALS['rackcity_head_extra'] = $config['head_extra'];

    get_header();
    echo '<main>';
    ob_start();
    include $template_path;
    echo rackcity_fix_encoding( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo '</main>';
    get_footer();

    return true;
}
