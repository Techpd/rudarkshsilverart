<?php
/**
 * Custom Post Types & Taxonomies — products, collections, testimonials, FAQs, team, gallery.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', 'rsa_register_post_types' );
function rsa_register_post_types(): void {

    /* Products */
    register_post_type( 'rsa_product', [
        'labels'             => rsa_cpt_labels( 'Product', 'Products' ),
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => [ 'slug' => 'products' ],
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'menu_icon'          => 'dashicons-store',
        'menu_position'      => 5,
        'show_in_rest'       => true,
    ] );
    register_taxonomy( 'rsa_product_cat', 'rsa_product', [
        'labels'       => rsa_tax_labels( 'Product Category', 'Product Categories' ),
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => [ 'slug' => 'product-category' ],
        'show_in_rest' => true,
    ] );

    /* Collections */
    register_post_type( 'rsa_collection', [
        'labels'       => rsa_cpt_labels( 'Collection', 'Collections' ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => [ 'slug' => 'collections' ],
        'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'menu_icon'    => 'dashicons-portfolio',
        'menu_position'=> 6,
        'show_in_rest' => true,
    ] );

    /* Testimonials */
    register_post_type( 'rsa_testimonial', [
        'labels'       => rsa_cpt_labels( 'Testimonial', 'Testimonials' ),
        'public'       => false,
        'show_ui'      => true,
        'supports'     => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'menu_icon'    => 'dashicons-format-quote',
        'menu_position'=> 7,
        'show_in_rest' => true,
    ] );

    /* FAQs */
    register_post_type( 'rsa_faq', [
        'labels'       => rsa_cpt_labels( 'FAQ', 'FAQs' ),
        'public'       => false,
        'show_ui'      => true,
        'supports'     => [ 'title', 'editor', 'custom-fields' ],
        'menu_icon'    => 'dashicons-editor-help',
        'menu_position'=> 8,
        'show_in_rest' => true,
    ] );

    /* Team */
    register_post_type( 'rsa_team', [
        'labels'       => rsa_cpt_labels( 'Team Member', 'Team Members' ),
        'public'       => false,
        'show_ui'      => true,
        'supports'     => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'menu_icon'    => 'dashicons-businessman',
        'menu_position'=> 9,
        'show_in_rest' => true,
    ] );

    /* Gallery */
    register_post_type( 'rsa_gallery', [
        'labels'       => rsa_cpt_labels( 'Gallery Item', 'Gallery' ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => [ 'slug' => 'gallery' ],
        'supports'     => [ 'title', 'thumbnail', 'editor', 'custom-fields' ],
        'menu_icon'    => 'dashicons-images-alt2',
        'menu_position'=> 10,
        'show_in_rest' => true,
    ] );
}

function rsa_cpt_labels( string $singular, string $plural ): array {
    return [
        'name'               => $plural,
        'singular_name'      => $singular,
        'add_new'            => "Add New {$singular}",
        'add_new_item'       => "Add New {$singular}",
        'edit_item'          => "Edit {$singular}",
        'new_item'           => "New {$singular}",
        'view_item'          => "View {$singular}",
        'search_items'       => "Search {$plural}",
        'not_found'          => "No {$plural} found",
        'not_found_in_trash' => "No {$plural} in trash",
    ];
}

function rsa_tax_labels( string $singular, string $plural ): array {
    return [
        'name'              => $plural,
        'singular_name'     => $singular,
        'search_items'      => "Search {$plural}",
        'all_items'         => "All {$plural}",
        'parent_item'       => "Parent {$singular}",
        'edit_item'         => "Edit {$singular}",
        'update_item'       => "Update {$singular}",
        'add_new_item'      => "Add New {$singular}",
        'new_item_name'     => "New {$singular} Name",
        'menu_name'         => $plural,
    ];
}

/* Flush rewrite rules on activation */
add_action( 'after_switch_theme', function() {
    rsa_register_post_types();
    flush_rewrite_rules();
} );
