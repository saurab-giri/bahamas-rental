<?php 
    function contact_page_popup() {
    ob_start();
    ?>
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
        </div>
    </div>
<script>
jQuery(document).ready(function($) {
    // Listen for successful Contact Form 7 submission
    $(document).on('wpcf7mailsent', function(event) {
        $('#quoteModal').css('display', 'flex').fadeIn();
		$('body').addClass('form-overlay');
		$('body').css('overflow', 'hidden');
    });
});
</script>

<?php
    return ob_get_clean();
}
add_shortcode('contact_page_popup_shortcode', 'contact_page_popup');