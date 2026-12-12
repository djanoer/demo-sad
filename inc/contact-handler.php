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
	$lang_hint = isset( $raw['lang'] ) ? strtolower( sanitize_text_field( wp_unslash( (string) $raw['lang'] ) ) ) : '';
	$is_en     = ( 0 === strpos( $lang_hint, 'en' ) ) || sad_is_english_request();

	$nonce = isset( $raw['nonce'] ) ? sanitize_text_field( wp_unslash( (string) $raw['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, SAD_CONTACT_NONCE ) ) {
		return array(
			'ok'          => false,
			'status_code' => 403,
			'message'     => $is_en
				? 'Form session expired. Please reload the page and try again.'
				: 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.',
		);
	}

	// Honeypot anti-spam trap.
	$honeypot = isset( $raw['website_hp'] ) ? trim( (string) wp_unslash( $raw['website_hp'] ) ) : '';
	if ( '' !== $honeypot ) {
		return array(
			'ok'          => false,
			'status_code' => 400,
			'message'     => $is_en
				? 'Submission rejected by spam protection.'
				: 'Pengiriman ditolak oleh filter keamanan.',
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
		return array(
			'ok'          => false,
			'status_code' => 422,
			'message'     => sad_ui_text( 'form_err_required', $is_en ),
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
		return array(
			'ok'          => false,
			'status_code' => 500,
			'message'     => sad_ui_text( 'form_err_send', $is_en ),
		);
	}

	return array(
		'ok'          => true,
		'status_code' => 200,
		'message'     => sad_ui_text( 'form_ok_send', $is_en ),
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
			array( 'message' => $result['message'] ),
			200
		);
	}

	wp_send_json_error(
		array( 'message' => $result['message'] ),
		$result['status_code']
	);
}
add_action( 'wp_ajax_' . SAD_CONTACT_ACTION, 'sad_handle_contact_ajax' );
add_action( 'wp_ajax_nopriv_' . SAD_CONTACT_ACTION, 'sad_handle_contact_ajax' );
