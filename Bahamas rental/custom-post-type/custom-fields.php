<?php
// Adding Gallery Box in project
function custom_gallery_meta_box() {
    add_meta_box(
        'custom_gallery',
        'Product Gallery',
        'custom_gallery_meta_box_callback',
        'products',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'custom_gallery_meta_box');

function custom_gallery_meta_box_callback($post) {
    wp_nonce_field('custom_gallery_nonce', 'custom_gallery_nonce_field');
    $gallery_images = get_post_meta($post->ID, '_custom_gallery', true) ?: [];
    ?>
    <div id="custom-gallery-container">
        <ul id="custom-gallery-list">
            <?php if (!empty($gallery_images)) : 
                foreach ($gallery_images as $image_id) : ?>
                    <li data-id="<?php echo esc_attr($image_id); ?>">
                        <img src="<?php echo esc_url(wp_get_attachment_thumb_url($image_id)); ?>" width="100">
                        <a href="#" class="remove-image">Remove</a>
                    </li>
                <?php endforeach;
            endif; ?>
        </ul>
        <input type="hidden" id="custom-gallery-input" name="custom_gallery" value="<?php echo esc_attr(json_encode($gallery_images)); ?>">
        <button type="button" class="button custom-gallery-upload">Add Images</button>
    </div>
    <?php
}
function save_custom_gallery($post_id) {
    if (!isset($_POST['custom_gallery_nonce_field']) || !wp_verify_nonce($_POST['custom_gallery_nonce_field'], 'custom_gallery_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    $gallery_data = isset($_POST['custom_gallery']) ? json_decode(stripslashes($_POST['custom_gallery']), true) : [];
    update_post_meta($post_id, '_custom_gallery', $gallery_data);
}
add_action('save_post', 'save_custom_gallery');