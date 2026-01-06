<?php
// Register Post Type: Products
function create_products_post_type() {
    $labels = array(
        'name'               => __( 'Products', 'ultrapress' ),
        'singular_name'      => __( 'Product', 'ultrapress' ),
        'menu_name'          => __( 'Products', 'ultrapress' ),
        'name_admin_bar'     => __( 'Products', 'ultrapress' ),
        'add_new'            => __( 'Add New', 'ultrapress' ),
        'add_new_item'       => __( 'Add New Product', 'ultrapress' ),
        'new_item'           => __( 'New Product', 'ultrapress' ),
        'edit_item'          => __( 'Edit Product', 'ultrapress' ),
        'view_item'          => __( 'View Product', 'ultrapress' ),
        'all_items'          => __( 'All Products', 'ultrapress' ),
        'search_items'       => __( 'Search Products', 'ultrapress' ),
        'parent_item_colon'  => __( 'Parent Product:', 'ultrapress' ),
        'not_found'          => __( 'No products found.', 'ultrapress' ),
        'not_found_in_trash' => __( 'No products found in Trash.', 'ultrapress' ),
    );

    $args = array(
        'label'              => __( 'Product', 'ultrapress' ),
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'products' ),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 11,
        'menu_icon'          => 'dashicons-admin-site-alt3',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => false,
    );

    register_post_type( 'products', $args );
}
add_action( 'init', 'create_products_post_type' );

// Register Custom Taxonomy: Product Category
function create_product_category_taxonomy() {
    $labels = array(
        'name'              => __( 'Product Categories', 'ultrapress' ),
        'singular_name'     => __( 'Product Category', 'ultrapress' ),
        'search_items'      => __( 'Search Categories', 'ultrapress' ),
        'all_items'         => __( 'All Categories', 'ultrapress' ),
        'parent_item'       => __( 'Parent Category', 'ultrapress' ),
        'parent_item_colon' => __( 'Parent Category:', 'ultrapress' ),
        'edit_item'         => __( 'Edit Category', 'ultrapress' ),
        'update_item'       => __( 'Update Category', 'ultrapress' ),
        'add_new_item'      => __( 'Add New Category', 'ultrapress' ),
        'new_item_name'     => __( 'New Category Name', 'ultrapress' ),
        'menu_name'         => __( 'Product Categories', 'ultrapress' ),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'product-category' ),
        'show_in_rest'      => true, // Enable REST API support
    );

    register_taxonomy( 'product_category', array( 'products'), $args );
}
add_action( 'init', 'create_product_category_taxonomy' );