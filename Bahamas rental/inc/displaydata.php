<?php
	if (!class_exists('WP_List_Table')) {
	    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
	}

	class Quote_List extends WP_List_Table {
		function __construct() {
	        global $status, $page;

	        parent::__construct(array(
	            'singular' => 'quote',
	            'plural' => 'quotes',
	        ));
	    }

	    function column_default($item, $column_name) {
	        return $item[$column_name];
	    }

        function get_columns() {
	        $columns = array(
	            'cb' => '<input type="checkbox" />',
	            'id' =>  __('Quote Id', 'ifb'),
	            'name' => __(' Name', 'ifb'),
	            'email' => __('Email', 'ifb'),
	            'phone' => __('Phone', 'ifb'),
				'product_title' => __('Product Title', 'ifb'),
	            'start_date' => __('Start Date', 'ifb'),
				'end_date' => __('End Date', 'ifb'),
				'quantity' => __('Quantity', 'ifb'),				
	            'comments' => __('Comments', 'ifb'),
	        );

	        return $columns;
	    }

	    function column_cb($item) {
	        return sprintf(
	            '<input type="checkbox" name="post[]" value="%s" />',
	            $item['id']
	        );
	    }

	    function get_bulk_actions() {
	        $actions = array(
	        	'trash' => __('Move to Trash', 'ifb'),
	    	);
	        return $actions;
	    }

	    function prepare_items() {
	        global $wpdb;
	       
	        $per_page = 20;
	        $columns = $this->get_columns();
	        $hidden = array('id');
	        $sortable = $this->get_sortable_columns();

	        $this->_column_headers = array($columns, $hidden, $sortable);

	        $s_keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

	        $table_name = $wpdb->prefix . 'request_quote_table';

	        $query = "SELECT * FROM $table_name"; // Filter out trashed quotes

	        if ($s_keyword) {
	            $query .= " AND (name LIKE '%%%s%%' OR title LIKE '%%%s%%')";
	            $query = $wpdb->prepare($query, $s_keyword, $s_keyword, $s_keyword);
	        }

	        $results = $wpdb->get_results($query);
	        $items = [];

	        if ($results) {
	            foreach ($results as $row) {
	                $items[] = array(
	                	'id' => $row->id,
	                    'name' => $row->name,
	                    'email' => $row->email,
	                    'phone' => $row->phone,
	                    'comments' => $row->comments,
	                    'product_title' => $row->title,
						'start_date' => $row->start_date,
						'end_date' => $row->end_date,
						'quantity' => $row->quantity,
	                );
	            }
	        }

	        $this->items = $items;

	        $total_items = count($items);

	        $this->set_pagination_args(array(
	            'total_items' => $total_items,
	            'per_page' => $per_page,
	            'total_pages' => ceil($total_items / $per_page),
	        ));
	    }

	}

	function quotedata_admin_menu() {
    	add_menu_page(__('Quotes', 'ifb'), __('Quotes', 'ifb'), 'manage_options', 'quote-data', 'quote_data_handler', 'dashicons-groups', 45);
	}

	add_action('admin_menu', 'quotedata_admin_menu');

	function quote_data_handler() {
	    $table = new Quote_list();
	    $table->prepare_items();
	    $table->process_bulk_action();
?>
	    <div class="wrap">
	        <div class="icon32 icon32-posts-post" id="icon-edit"><br></div>
	        <h2>Quote Data</h2>

	        <form method="post">
	            <?php $table->display(); ?>
	        </form>
	    </div>

	    <script type="text/javascript">
        jQuery(document).ready(function ($) {
            $('#doaction, #doaction2').on('click', function () {
                var action = $('#bulk-action-selector-top, #bulk-action-selector-bottom').val();
                if (action === 'trash') { // Handle "Move to Trash" action
		            moveQuoteToTrash();
		            return false; // Prevent the default form submission
		        }
            });
            function moveQuoteToTrash() {
                var quoteIds = [];

                // Get selected rows
                $('input[name="post[]"]:checked').each(function () {
                    var row = $(this).closest('tr');
                    var quoteId = row.find('input[type="checkbox"]').val();
                    quoteIds.push(quoteId);
                });

                if (quoteIds.length === 0) {
                    alert('Please select at least one item.');
                    return;
                }

                // Send an AJAX request to move quotes to trash
                $.ajax({
                    type: 'POST',
                    url: ajaxurl,
                    dataType: 'json',
                    data: {
                        action: 'move_quote_to_trash',
                        quote_ids: quoteIds
                    },
                    success: function (response) {
                        alert(response.message);
                        location.reload(); 
                    },
                    error: function () {
                        alert('Error moving quote to trash.');
                    }
                });
            }
        });
        </script>
    	<?php
	}


	add_action('wp_ajax_move_quote_to_trash', 'move_quote_to_trash');  
	function move_quote_to_trash() {
	    $quoteIds = isset($_POST['quote_ids']) ? $_POST['quote_ids'] : array();

	    if (empty($quoteIds)) {
	        wp_send_json(array('status'=>'failed','message' => 'No items selected.'));
	    }
		delete_selected_quotes($quoteIds);

	    wp_send_json(array('status'=>'success', 'message' => 'Selected quote deleted successfully.'));
	    die();
	}
		
	function delete_selected_quotes($quoteIds) {
	    global $wpdb;
	    $table_name = $wpdb->prefix . 'request_quote_table';

	    foreach ($quoteIds as $quoteId) {
	        // Update the is_trashed column to mark the quote as trashed
	        $wpdb->delete(
	            $table_name,
	            array('id' => $quoteId)
	        );
	    }
	}