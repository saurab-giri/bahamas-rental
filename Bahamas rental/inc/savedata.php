<?php
 add_action('wpcf7_mail_sent', 'save_cf7_submission_to_db');

function save_cf7_submission_to_db($contact_form) {
    global $wpdb;

	if ($contact_form->title() === 'Request a quote form') {
		$submission = WPCF7_Submission::get_instance();

		if ($submission) {
			$posted_data = $submission->get_posted_data();
			$name = isset($posted_data['text-646']) ? sanitize_text_field($posted_data['text-646']) : '';
			$phone = isset($posted_data['tel-494']) ? preg_replace('/\D/', '', sanitize_text_field($posted_data['tel-494'])) : '';
			$email = isset($posted_data['email-798']) ? sanitize_email($posted_data['email-798']) : '';
			$start_date = isset($posted_data['start-date']) ? sanitize_text_field($posted_data['start-date']) : '';
			$end_date = isset($posted_data['end-date']) ? sanitize_text_field($posted_data['end-date']) : '';
			$quantity = isset($posted_data['quantity']) ? intval($posted_data['quantity']) : '';
			$comment = isset($posted_data['textarea-380']) ? sanitize_textarea_field($posted_data['textarea-380']) : '';
			$product_title = isset($posted_data['product-title']) ? sanitize_text_field($posted_data['product-title']) : '';

			$table_name = $wpdb->prefix . 'request_quote_table';

			$wpdb->insert($table_name, [
				'name' => $name,
				'phone' => $phone,
				'email' => $email,
				'comments' => $comment,
				'title' => $product_title,
				'start_date' => $start_date,
				'end_date' => $end_date,
				'quantity' => $quantity,
				'submitted_at' => current_time('mysql')
			]);
			if ($inserted === false) {
				// Failure message
				$submission->set_status('aborted');
				$submission->set_response(__('There was an error saving your message. Please try again.', 'ultrapress'));
			}
		}
	}
}