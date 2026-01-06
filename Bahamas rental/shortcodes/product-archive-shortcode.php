<?php
function product_list_shortcode() {
    ob_start();

    // Get all product categories
    $categories = get_terms([
        'taxonomy'   => 'product_category',
        'hide_empty' => false,
    ]);
    ?>
    <div class="product-container-wrapper">
        <div class="product-container">
            <div class="product-archive-heading">
                <div class="product-filter">
                    <label for="product-category">Filter</label>
                    <select id="product-category">
                        <option value="">Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo esc_attr($category->slug); ?>">
                                <?php echo esc_html($category->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
				<!-- Sort By Dropdown -->
                <div class="product-sort">
                    <label for="product-sort">Sort By</label>
                    <select id="product-sort">
						<option value="">Sort by</option>
                        <option value="date">Latest</option>
                        <option value="title">Ascending</option>
                        <option value="rand">Random</option>
                    </select>
                </div>
            </div>	

            <div class="product-content-section">
                <div id="product-list" class="product-grid">
                    <?php echo fetch_products(); // Load all products initially ?>
                </div>
            </div>
            <style>
                #product-list {
                    transition: min-height 0.3s ease-in-out;
                    position: relative;
                }
            </style>
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('product_list', 'product_list_shortcode');

function fetch_products($category = [], $orderby = 'date') {
    $args = [
        'post_type'      => 'products',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
		'orderby'        => $orderby,
        'order'          => 'DESC',
    ];

    if (!empty($category)) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'product_category',
                'field'    => 'slug',
                'terms'    => (array) $category, // Ensure it's an array
                'operator' => 'IN',
            ],
        ];
    }

    $query = new WP_Query($args);
    ob_start();

    if ($query->have_posts()) :
        echo '<div class="product-grid-container">';
        while ($query->have_posts()) : $query->the_post();
            $image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
			$product_price = get_field('product_price');
			$duration = get_field('duration');
			$product_id = get_the_ID();
			$product_categories = wp_get_post_terms($product_id, 'product_category', array('fields' => 'slugs'));
            ?>
            <div class="product-item" data-categories="<?php echo esc_attr(json_encode($product_categories)); ?>" >
                <div class="product-image">
                    <a href="<?php echo get_permalink(); ?>">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title(); ?>">
                    </a>
                </div>
                <div class="product-info">
                    <a href="<?php echo get_permalink(); ?>">
                        <h4 class="product-title"><?php the_title(); ?></h4>
                    </a>
                    <p class="product-description"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
					<div class="price-button-wrapper">
						<?php if(!empty($product_price)): ?>
						<div class="price-section">
							<?php if(!empty($product_price)): ?>
							<h4>$<?php echo esc_html($product_price);?></h4>
							<?php endif; ?>
							<?php if(!empty($duration)): ?>
							<span>/ <?php echo esc_html($duration);?></span>
							<?php endif; ?>
						</div>
						<?php endif; ?>
						<div class="view-button-section">
							<a href="<?php echo get_permalink(); ?>" class="elementor-button"> VIEW MORE</a>
						</div>
					</div>
                </div>
            </div>
            <?php
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p>No products found.</p>';
    endif;

    return ob_get_clean();
}


function ajax_filter_products() {
    $category = isset($_POST['category']) ? $_POST['category'] : []; 
	$orderby = isset($_POST['orderby']) ? sanitize_text_field($_POST['orderby']) : 'date';
	// Ensure category is an array
    if (!empty($category) && !is_array($category)) {
        $category = explode(',', sanitize_text_field($category)); 
    }
    echo fetch_products($category, $orderby);
    wp_die();
}
add_action('wp_ajax_filter_products', 'ajax_filter_products');
add_action('wp_ajax_nopriv_filter_products', 'ajax_filter_products');

function get_category_count() {
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';

    if (!empty($category)) {
        $args = [
            'post_type'      => 'products',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'tax_query'      => [
                [
                    'taxonomy' => 'product_category',
                    'field'    => 'slug',
                    'terms'    => $category,
                ],
            ],
        ];

        $query = new WP_Query($args);
        echo $query->found_posts; // Return count
        wp_die();
    }
    echo 0;
    wp_die();
}
add_action('wp_ajax_get_category_count', 'get_category_count');
add_action('wp_ajax_nopriv_get_category_count', 'get_category_count');

