<?php get_header(); ?>

<?php
while ( have_posts() ) :
    the_post();
    $gallery_images = get_post_meta(get_the_ID(), '_custom_gallery', true);
    $product_price = get_field('product_price');
    $duration = get_field('duration');
    $specifications = get_field('specifications');
	$terms = get_the_terms(get_the_ID(), 'product_category');
?>
    <div class="product-single-container">
        <div class="product-top-category">
			<span><a href="/bahamas-machine-rental/machine-rentals/">Machine rentals</a> <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" viewBox="0 0 8 14" fill="none">
<path d="M7.08128 7.33128L0.831276 13.5813C0.742417 13.6641 0.624888 13.7092 0.50345 13.707C0.382012 13.7049 0.266146 13.6557 0.180263 13.5698C0.0943799 13.4839 0.0451844 13.368 0.0430418 13.2466C0.0408991 13.1252 0.0859766 13.0076 0.168777 12.9188L6.08675 7.00003L0.168777 1.08128C0.0859766 0.992417 0.0408991 0.874888 0.0430418 0.753449C0.0451844 0.632011 0.0943799 0.516146 0.180263 0.430262C0.266146 0.344379 0.382012 0.295184 0.50345 0.293042C0.624888 0.290899 0.742417 0.335976 0.831276 0.418776L7.08128 6.66878C7.16906 6.75667 7.21836 6.87581 7.21836 7.00003C7.21836 7.12424 7.16906 7.24338 7.08128 7.33128Z" fill="black"/>
</svg> <?php 
            if (!empty($terms) && !is_wp_error($terms)) {
                echo esc_html($terms[0]->name); // Display the first term
            }
            ?></span>     
        </div>
        <div class="product-single-wrapper">
            <div class="product-single-slider">
                <?php if (!empty($gallery_images)) : ?>
                    <div class="product-slider">
                        <?php foreach ($gallery_images as $image_id) : ?>
                            <div class="slider-item">
								<?php echo wp_get_attachment_image($image_id, 'large', false, array('class' => 'open-popup')); ?>
							</div>

                        <?php endforeach; ?>
                    </div>

                    <div class="product-thumbnails">
                        <?php foreach ($gallery_images as $image_id) : ?>
                            <div class="thumbnail-item">
                                <?php echo wp_get_attachment_image($image_id, 'large'); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
			
            <div class="product-single-content">
                <h1><?php the_title(); ?></h1>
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
                <div class="product-accordion">
                    <div class="accordion-item">
                        <div class="accordion-heading">
                            <h4>DESCRIPTION</h4>
                            <div class="accordion-button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="10" viewBox="0 0 18 10" fill="none">
                                    <path d="M9.39714 1.10249L16.8971 8.60249C16.9965 8.70912 17.0506 8.85016 17.048 8.99588C17.0455 9.14161 16.9864 9.28065 16.8834 9.38371C16.7803 9.48677 16.6413 9.5458 16.4955 9.54837C16.3498 9.55095 16.2088 9.49685 16.1021 9.39749L8.99964 2.29593L1.89714 9.39749C1.79051 9.49685 1.64947 9.55095 1.50375 9.54837C1.35802 9.5458 1.21898 9.48677 1.11592 9.38371C1.01286 9.28065 0.953831 9.14161 0.95126 8.99588C0.948688 8.85016 1.00278 8.70912 1.10214 8.60249L8.60214 1.10249C8.70761 0.997154 8.85058 0.937987 8.99964 0.937987C9.1487 0.937987 9.29167 0.997154 9.39714 1.10249Z" fill="black"/>
                                </svg>
                            </div>
                        </div>
                        <div class="accordion-content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-heading">
                            <h4>SPECIFICATIONS</h4>
                            <div class="accordion-button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="10" viewBox="0 0 18 10" fill="none">
                                    <path d="M9.39714 1.10249L16.8971 8.60249C16.9965 8.70912 17.0506 8.85016 17.048 8.99588C17.0455 9.14161 16.9864 9.28065 16.8834 9.38371C16.7803 9.48677 16.6413 9.5458 16.4955 9.54837C16.3498 9.55095 16.2088 9.49685 16.1021 9.39749L8.99964 2.29593L1.89714 9.39749C1.79051 9.49685 1.64947 9.55095 1.50375 9.54837C1.35802 9.5458 1.21898 9.48677 1.11592 9.38371C1.01286 9.28065 0.953831 9.14161 0.95126 8.99588C0.948688 8.85016 1.00278 8.70912 1.10214 8.60249L8.60214 1.10249C8.70761 0.997154 8.85058 0.937987 8.99964 0.937987C9.1487 0.937987 9.29167 0.997154 9.39714 1.10249Z" fill="black"/>
                                </svg>
                            </div>
                        </div>
                        <div class="accordion-content">
                            <?php echo $specifications; ?>
                        </div>
                    </div>
                </div>
                <div class="request-quote-button-section">
                    <a href="<?php echo get_permalink(); ?>" class="elementor-button request-quote">REQUEST A QUOTE</a>
                </div>
            </div>
        </div>     
    </div>
    <!-- Modal for Contact Form -->
    <div id="quoteModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                    <path d="M18 33C26.25 33 33 26.25 33 18C33 9.75 26.25 3 18 3C9.75 3 3 9.75 3 18C3 26.25 9.75 33 18 33Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M13.7549 22.245L22.2449 13.755" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22.2449 22.245L13.7549 13.755" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>      
            </span>
            <div class="success-message" style="display: none;">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo.svg" alt="Logo">
                <p>We appreciate you getting in touch with us. We will be in contact with you shortly to address your queries and help you get things              done.
                </p>
            </div>
            <div class="request-quote-contact-form">
				<h3>Request a quote</h3>
            <?php echo do_shortcode('[contact-form-7 id="1eefa19" title="Request a quote form"]'); ?>
            </div>
        </div>
    </div>

<div id="custom-lightbox">
	<span id="close-lightbox">
		<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
			<path d="M12.9563 12.2938C13.0023 12.3367 13.0393 12.3884 13.0649 12.4459C13.0905 12.5034 13.1043 12.5655 13.1054 12.6285C13.1065 12.6914 13.0949 12.7539 13.0714 12.8123C13.0478 12.8706 13.0127 12.9237 12.9682 12.9682C12.9237 13.0127 12.8706 13.0478 12.8123 13.0714C12.7539 13.0949 12.6914 13.1065 12.6285 13.1054C12.5655 13.1043 12.5034 13.0905 12.4459 13.0649C12.3884 13.0393 12.3367 13.0023 12.2938 12.9563L7.00003 7.66331L1.70628 12.9563C1.61742 13.0391 1.49989 13.0842 1.37845 13.082C1.25701 13.0799 1.14115 13.0307 1.05526 12.9448C0.969379 12.8589 0.920184 12.743 0.918042 12.6216C0.915899 12.5002 0.960976 12.3826 1.04378 12.2938L6.33675 7.00003L1.04378 1.70628C0.960976 1.61742 0.915899 1.49989 0.918042 1.37845C0.920184 1.25701 0.969379 1.14115 1.05526 1.05526C1.14115 0.969379 1.25701 0.920184 1.37845 0.918042C1.49989 0.915899 1.61742 0.960976 1.70628 1.04378L7.00003 6.33675L12.2938 1.04378C12.3826 0.960976 12.5002 0.915899 12.6216 0.918042C12.743 0.920184 12.8589 0.969379 12.9448 1.05526C13.0307 1.14115 13.0799 1.25701 13.082 1.37845C13.0842 1.49989 13.0391 1.61742 12.9563 1.70628L7.66331 7.00003L12.9563 12.2938Z" fill="black"/>
     	</svg>
	</span>
	<img id="lightbox-img" src="" alt="Popup Image">
	<button id="prev-img">&#10094;</button>
	<button id="next-img">&#10095;</button>
</div>

    <script>
        jQuery(document).ready(function($) {
            // Get product ID and Title (assuming you're on a single product page)
            var productId = <?php echo get_the_ID(); ?>;
            var productTitle = "<?php echo get_the_title(); ?>";

            // Show the modal when the button is clicked
            $('.request-quote').on('click', function(e) {
                e.preventDefault();
                
                // Populate the hidden fields with product ID and title
                $('#product-id').val(productId);
                $('#product-title').val(productTitle);

                // Show the modal
				$('#quoteModal').css('display', 'flex').hide().fadeIn();
				$('body').addClass('form-overlay');
            });
        });
    </script>

	<div class="related-product-section">
		<div class="related-product-container">
			<h2>TOP EQUIPMENT RENTALS</h2>
			<?php echo do_shortcode('[home_product_list]'); ?>
		</div>   
	</div>

<?php endwhile; ?>

<?php get_footer(); ?>
