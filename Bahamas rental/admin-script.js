jQuery(document).ready(function($) {
 // product gallery js
    var mediaUploader;
    $('.custom-gallery-upload').click(function(e) {
        e.preventDefault();
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }
        mediaUploader = wp.media({
            title: 'Choose Images',
            library: { type: 'image' },
            button: { text: 'Add to Gallery' },
            multiple: true
        });
        mediaUploader.on('select', function() {
            var images = mediaUploader.state().get('selection').map(function(attachment) {
                attachment = attachment.toJSON();
                return attachment.id;
            });
            var galleryList = $('#custom-gallery-list');
            var galleryInput = $('#custom-gallery-input');
            var galleryData = JSON.parse(galleryInput.val() || '[]');
            images.forEach(function(id) {
                if (!galleryData.includes(id)) {
                    galleryData.push(id);
                    var imgURL = wp.media.attachment(id).get('url');
                    galleryList.append('<li data-id="' + id + '"><img src="' + imgURL + '" width="100"><a href="#" class="remove-image">Remove</a></li>');
                }
            });
            galleryInput.val(JSON.stringify(galleryData));
        });
        mediaUploader.open();
    });

    $(document).on('click', '.remove-image', function(e) {
        e.preventDefault();
        var listItem = $(this).closest('li');
        var imageId = listItem.data('id');
        var galleryInput = $('#custom-gallery-input');
        var galleryData = JSON.parse(galleryInput.val() || '[]').filter(id => id != imageId);
        galleryInput.val(JSON.stringify(galleryData));
        listItem.remove();
    });
})