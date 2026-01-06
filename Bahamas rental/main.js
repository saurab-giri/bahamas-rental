jQuery(document).ready(function($) {
	
	$(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('header').addClass('sticky');
        } else {
            $('header').removeClass('sticky');
        }
    });
	
	// Handle category selection	
    let selectedFilters = [];
    $('#product-category').change(function() {
        var category = $(this).val();
        if (category && !selectedFilters.includes(category)) {
            selectedFilters.push(category);
            updateSelectedFilters();
            filterProducts();
        }
    });

    // Handle sort selection
    $('#product-sort').change(function() {
        filterProducts();
    });

    function updateSelectedFilters() {
    let filterContainer = $('#selected-filters');

    if (selectedFilters.length === 0) {
        filterContainer.fadeOut(200, function () {
            $(this).remove();
        });
        return;
    }

    if (filterContainer.length === 0) {
        $('.product-content-section').prepend('<div id="selected-filters" class="selected-filters"></div>');
        filterContainer = $('#selected-filters');
    }

    filterContainer.html('').hide(); // Hide initially for animation

    let filterPromises = selectedFilters.map(function (filter) {
        return $.ajax({
            type: 'POST',
            url: ajax_object.ajax_url,
            data: { action: 'get_category_count', category: filter }
        }).then(count => {
            return `
                <span class="filter-tag fade-in">
                    ${filter} (${count}) 
                    <span class="remove-filter" data-filter="${filter}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M12.9563 12.2938C13.0023 12.3367 13.0393 12.3884 13.0649 12.4459C13.0905 12.5034 13.1043 12.5655 13.1054 12.6285C13.1065 12.6914 13.0949 12.7539 13.0714 12.8123C13.0478 12.8706 13.0127 12.9237 12.9682 12.9682C12.9237 13.0127 12.8706 13.0478 12.8123 13.0714C12.7539 13.0949 12.6914 13.1065 12.6285 13.1054C12.5655 13.1043 12.5034 13.0905 12.4459 13.0649C12.3884 13.0393 12.3367 13.0023 12.2938 12.9563L7.00003 7.66331L1.70628 12.9563C1.61742 13.0391 1.49989 13.0842 1.37845 13.082C1.25701 13.0799 1.14115 13.0307 1.05526 12.9448C0.969379 12.8589 0.920184 12.743 0.918042 12.6216C0.915899 12.5002 0.960976 12.3826 1.04378 12.2938L6.33675 7.00003L1.04378 1.70628C0.960976 1.61742 0.915899 1.49989 0.918042 1.37845C0.920184 1.25701 0.969379 1.14115 1.05526 1.05526C1.14115 0.969379 1.25701 0.920184 1.37845 0.918042C1.49989 0.915899 1.61742 0.960976 1.70628 1.04378L7.00003 6.33675L12.2938 1.04378C12.3826 0.960976 12.5002 0.915899 12.6216 0.918042C12.743 0.920184 12.8589 0.969379 12.9448 1.05526C13.0307 1.14115 13.0799 1.25701 13.082 1.37845C13.0842 1.49989 13.0391 1.61742 12.9563 1.70628L7.66331 7.00003L12.9563 12.2938Z" fill="black"/>
                        </svg>
                    </span>
                </span>`;
        });
    });

    Promise.all(filterPromises).then(filterElements => {
        filterContainer.html(filterElements.join(''));

        if (selectedFilters.length > 0) {
            filterContainer.append('<span class="remove-all fade-in">Remove all filters</span>');
        }

        filterContainer.fadeIn(300); // Smoothly show the container
    });

    // Remove a filter smoothly
    $(document).off('click', '.remove-filter').on('click', '.remove-filter', function () {
        let filterToRemove = $(this).data('filter');
        $(this).closest('.filter-tag').fadeOut(200, function () {
            selectedFilters = selectedFilters.filter(f => f !== filterToRemove);
            updateSelectedFilters();
            filterProducts();
        });
    });

    // Remove all filters smoothly
    $(document).off('click', '.remove-all').on('click', '.remove-all', function () {
        $('.filter-tag, .remove-all').fadeOut(200, function () {
            selectedFilters = [];
            updateSelectedFilters();
            filterProducts();
        });
    });
}

    // AJAX function to filter products
    function filterProducts() {
        var category = selectedFilters;
        var orderby = $('#product-sort').val();
        var productList = $('#product-list');

        productList.css({'min-height': productList.outerHeight() + 'px', 'position': 'relative'});

        $.ajax({
            type: 'POST',
            url: ajax_object.ajax_url,
            data: {
                action: 'filter_products',
                category: category,
                orderby: orderby
            },
            success: function(response) {
                productList.fadeOut(100, function () {
                    productList.html(response).fadeIn(300, function () {
                        productList.css({'min-height': '', 'position': ''});
                    });
                });
            }
        });
    }
	
	$('.product-slider').slick({
			slidesToShow: 1,
			slidesToScroll: 1,
			arrows: true,
			fade: true,
			asNavFor: '.product-thumbnails'
		});

    $('.product-thumbnails').slick({
        slidesToShow: 3, // Show 3 thumbnails
        dots: false,
        asNavFor: '.product-slider',
        centerMode: true,
		centerPadding: '0',
        focusOnSelect: true, 
        infinite: true, 
        draggable: true, 
        swipe: true,
        arrows: false,
		responsive: [
			{ breakpoint: 1024, settings: { slidesToShow: 3 } },
			{ breakpoint: 768, settings: { slidesToShow: 4, slidesToScroll: 1  } }
		]
    });

    // Update active class on thumbnails when main slider changes
    $('.product-slider').on('afterChange', function(event, slick, currentSlide) {
        $('.product-thumbnails .thumbnail-item').removeClass('active');
        $('.product-thumbnails .thumbnail-item').eq(currentSlide).addClass('active');
    });

    //  Clicking a thumbnail should change the main image and update active state
    $('.product-thumbnails .thumbnail-item').on('click', function() {
        var index = $(this).index();
        $('.product-slider').slick('slickGoTo', index);
    });
	
	// 	single page accordion
	// Initially show all accordion content
	$('.accordion-content').show();
	$('.accordion-button svg').addClass('rotate');

	// Toggle the accordion content on click
	$('.accordion-heading').on('click', function() {
		var content = $(this).next('.accordion-content');
		var button = $(this).find('.accordion-button');

		// Toggle the content visibility
		content.slideToggle();

		// Change the icon direction based on the content visibility
		button.find('svg').toggleClass('rotate');
	});
	
	// Close the modal when the close button is clicked
	$('.close-btn').on('click', function() {
		$('#quoteModal').fadeOut();
		$('body').removeClass('form-overlay');
		$('body').css('overflow', '');
	});

	// Close the modal if clicked outside the modal content
	$(window).on('click', function(event) {
		if ($(event.target).is('#quoteModal')) {
			$('#quoteModal').fadeOut();
			$('body').removeClass('form-overlay');
			$('body').css('overflow', '');
		}
	});
	// Show success message when the form is successfully submitted
	$('body').on('wpcf7mailsent', function(event) {
		// Hide the contact form and show the success message
		$('.request-quote-contact-form').hide();
		$('.success-message').show();
		$('.wpcf7-response-output').hide();
	});
	
	// Custom Lightbox in single page image slider
    let currentIndex = 0;
    let images = [];

    $('.open-popup').each(function(index) {
        images.push($(this).attr('src'));
        $(this).attr('data-index', index);
    });

    $('.open-popup').click(function() {
        currentIndex = parseInt($(this).attr('data-index'));
        $('#lightbox-img').attr('src', images[currentIndex]);
        $('#custom-lightbox').css('display', 'flex').hide().fadeIn();
        $('body').css('overflow', 'hidden');
    });

    $('#close-lightbox').click(function() {
        $('#custom-lightbox').fadeOut();
        $('body').css('overflow', '');
    });
	// Close the modal if clicked outside the modal content
	$(window).on('click', function(event) {
		if ($(event.target).is('#custom-lightbox')) {
			$('#custom-lightbox').fadeOut();
			$('body').css('overflow', '');
		}
	});
    $('#prev-img').click(function() {
        $('#lightbox-img').fadeOut(300, function() { // Fade out first
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            $(this).attr('src', images[currentIndex]).fadeIn(300); // Change src and fade in
        });
    });

    $('#next-img').click(function() {
        $('#lightbox-img').fadeOut(300, function() { // Fade out first
            currentIndex = (currentIndex + 1) % images.length;
            $(this).attr('src', images[currentIndex]).fadeIn(300); 
        });
    });
	
	let dateField = $(".start-date");

    if (dateField.length) {
        let today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format
        dateField.attr("min", today);
    }
	

});
