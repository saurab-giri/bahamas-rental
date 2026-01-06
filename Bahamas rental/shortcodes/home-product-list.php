<?php
function home_product_list_shortcode() {
    ob_start();
	$args = [
        'post_type'      => 'products',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
    ];
    $query = new WP_Query($args);

    if ($query->have_posts()) :
        echo '<div class="product-grid-container">';
        while ($query->have_posts()) : 
			$query->the_post();
				$image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
				$product_price = get_field('product_price');
				$duration = get_field('duration');
				?>
				<div class="product-item">
					<div class="product-image">
						<a href="<?php echo get_permalink(); ?>">
							<img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title(); ?>">
						</a>
					</div>				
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
							<a href="<?php echo get_permalink(); ?>" class="elementor-button"> RENT NOW</a>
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
add_shortcode('home_product_list', 'home_product_list_shortcode');