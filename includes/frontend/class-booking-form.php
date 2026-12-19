<?php
/**
 * Booking form renderer.
 *
 * @package ArunHub Booking
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders the multi-step booking form and enqueues required assets.
 */
class AppointKit_Booking_Form {

	/**
	 * Enqueue frontend assets.
	 */
	public static function enqueue_assets() {
		wp_enqueue_style(
			'appointkit-frontend',
			APPOINTKIT_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			APPOINTKIT_VERSION
		);

		wp_enqueue_script(
			'appointkit-timezone-converter',
			APPOINTKIT_PLUGIN_URL . 'assets/js/timezone-converter.js',
			array(),
			APPOINTKIT_VERSION,
			true
		);

		$deps = array( 'appointkit-timezone-converter' );

		// Stripe.js must be loaded from Stripe's CDN (their ToS forbids bundling it),
		// so only request it when Stripe is actually configured. Otherwise a site
		// taking free bookings would make a third-party request it never needs.
		if ( appointkit_stripe_is_configured() ) {
			wp_enqueue_script(
				'stripe-js',
				'https://js.stripe.com/v3/',
				array(),
				null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
				true
			);
			$deps[] = 'stripe-js';
		}

		wp_enqueue_script(
			'appointkit-booking-form',
			APPOINTKIT_PLUGIN_URL . 'assets/js/frontend.js',
			$deps,
			APPOINTKIT_VERSION,
			true
		);

		wp_localize_script(
			'appointkit-booking-form',
			'appointkitForm',
			array(
				'apiBase'           => rest_url( 'appointkit/v1' ),
				'nonce'             => wp_create_nonce( 'wp_rest' ),
				'stripePublishableKey' => appointkit_get_stripe_pk(),
				'currency'          => get_option( 'appointkit_currency', 'usd' ),
				'i18n'              => array(
					'selectService'  => __( 'Select a service', 'arunhub-booking' ),
					'selectStaff'    => __( 'Select a staff member', 'arunhub-booking' ),
					'selectDate'     => __( 'Select a date', 'arunhub-booking' ),
					'selectTime'     => __( 'Select a time', 'arunhub-booking' ),
					'fillDetails'    => __( 'Enter your details', 'arunhub-booking' ),
					'payAndConfirm'  => __( 'Pay & Confirm', 'arunhub-booking' ),
					'confirm'        => __( 'Confirm Booking', 'arunhub-booking' ),
					'loading'        => __( 'Loading…', 'arunhub-booking' ),
					'noSlots'        => __( 'No available times for this date. Please choose another date.', 'arunhub-booking' ),
					'errorOccurred'  => __( 'An error occurred. Please try again.', 'arunhub-booking' ),
					'anyStaff'       => __( 'Any available', 'arunhub-booking' ),
				),
			)
		);
	}

	/**
	 * Render the booking form HTML.
	 *
	 * @param array $atts Shortcode/block attributes.
	 * @return string
	 */
	public static function render( array $atts = array() ) {
		$defaults = array(
			'service_id' => 0,
			'staff_id'   => 0,
		);
		$atts = wp_parse_args( $atts, $defaults );

		self::enqueue_assets();

		ob_start();
		include APPOINTKIT_PLUGIN_DIR . 'templates/frontend/booking-form.php';
		return ob_get_clean();
	}
}
