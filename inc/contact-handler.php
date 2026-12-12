<?php
/**
 * Contact Form Submission Handler (AJAX & Standard POST)
 *
 * Validates visitor input, enforces nonce & honeypot anti-spam checks,
 * sends email via wp_mail() to a configurable placeholder address, and
 * returns explicit bilingual success or failure responses (FR-13, TC-14).
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Processes contact form submission data and dispatches email.
 *
 * @param array<string, mixed> $raw Raw POST array.
 * @return array{ok: bool, status_code: int, message_id: string, message_en: string}
 */
function sad_process_contact_submission( $raw ) {
	$nonce = isset( $raw['nonce'] ) ? sanitize_text_field( wp_unslash( (string) $raw['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, SAD_CONTACT_NONCE ) ) {
		return array(
			'ok'          => false,
			'status_code' => 403,
			'message_id'  => 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.',
			'message_en'  => 'Form session expired. Please reload the page and try again.',
		);
	}

	// Honeypot anti-spam trap.
	$honeypot = isset( $raw['website_hp'] ) ? trim( (string) wp_unslash( $raw['website_hp'] ) ) : '';
	if ( '' !== $honeypot ) {
		return array(
			'ok'          => false,
			'status_code' => 400,
			'message_id'  => 'Pengiriman ditolak oleh filter keamanan.',
			'message_en'  => 'Submission rejected by spam protection.',
		);
	}

	$name    = isset( $raw['name'] ) ? sanitize_text_field( wp_unslash( (string) $raw['name'] ) ) : '';
	$email   = isset( $raw['email'] ) ? sanitize_email( wp_unslash( (string) $raw['email'] ) ) : '';
	$topic   = isset( $raw['topic'] ) ? sanitize_key( wp_unslash( (string) $raw['topic'] ) ) : 'general';
	$message = isset( $raw['message'] ) ? sanitize_textarea_field( wp_unslash( (string) $raw['message'] ) ) : '';

	$allowed_topics = array( 'amdk', 'suade', 'general' );
	if ( ! in_array( $topic, $allowed_topics, true ) ) {
		$topic = 'general';
	}

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$err = sad_ui_pair( 'form_err_required' );
		return array(
			'ok'          => false,
			'status_code' => 422,
			'message_id'  => $err['id'],
			'message_en'  => $err['en'],
		);
	}

	// Placeholder recipient configured in WordPress options (never an invented client email).
	$recipient = (string) get_option( SAD_OPTION_CONTACT_EMAIL, '' );
	if ( ! is_email( $recipient ) ) {
		$recipient = (string) get_option( 'admin_email', '' );
	}

	$subject = sprintf(
		'[DEMO %s] %s — %s',
		SAD_COMPANY_NAME,
		strtoupper( $topic ),
		$name
	);

	$body = sprintf(
		"Demo Contact Form Submission (%s)\n\nName: %s\nEmail: %s\nTopic: %s\n\nMessage:\n%s\n\n---\nNote: This message was submitted via the staging demo site.",
		SAD_COMPANY_NAME,
		$name,
		$email,
		$topic,
		$message
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	);

	// Allow QA hooks/filters to simulate failure for TC-14 verification.
	$mail_override = apply_filters( 'sad_contact_mail_override', null, $raw );
	if ( null !== $mail_override ) {
		$sent = (bool) $mail_override;
	} else {
		$sent = is_email( $recipient ) ? wp_mail( $recipient, $subject, $body, $headers ) : false;
	}

	if ( ! $sent ) {
		$fail = sad_ui_pair( 'form_err_send' );
		return array(
			'ok'          => false,
			'status_code' => 500,
			'message_id'  => $fail['id'],
			'message_en'  => $fail['en'],
		);
	}

	$ok = sad_ui_pair( 'form_ok_send' );
	return array(
		'ok'          => true,
		'status_code' => 200,
		'message_id'  => $ok['id'],
		'message_en'  => $ok['en'],
	);
}

/**
 * Handles AJAX submissions from logged-in and guest visitors.
 *
 * @return void
 */
function sad_handle_contact_ajax() {
	$result = sad_process_contact_submission( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified inside handler.

	if ( $result['ok'] ) {
		wp_send_json_success(
			array(
				'message_id' => $result['message_id'],
				'message_en' => $result['message_en'],
			),
			200
		);
	}

	wp_send_json_error(
		array(
			'message_id' => $result['message_id'],
			'message_en' => $result['message_en'],
		),
		$result['status_code']
	);
}
add_action( 'wp_ajax_' . SAD_CONTACT_ACTION, 'sad_handle_contact_ajax' );
add_action( 'wp_ajax_nopriv_' . SAD_CONTACT_ACTION, 'sad_handle_contact_ajax' );
