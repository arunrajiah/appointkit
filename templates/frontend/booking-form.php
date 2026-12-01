<?php
/**
 * Booking form template.
 *
 * Variables available: $atts (array with service_id, staff_id).
 *
 * @package SlotKit
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="appointkit-booking-form"
	data-service-id="<?php echo absint( $atts['service_id'] ); ?>"
	data-staff-id="<?php echo absint( $atts['staff_id'] ); ?>"
	data-nonce="<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>">

	<div class="appointkit-steps">
		<ol class="appointkit-step-nav" aria-label="<?php esc_attr_e( 'Booking steps', 'slotkit' ); ?>">
			<li class="appointkit-step-nav__item is-active" data-step="1"><?php esc_html_e( 'Service', 'slotkit' ); ?></li>
			<li class="appointkit-step-nav__item" data-step="2"><?php esc_html_e( 'Staff', 'slotkit' ); ?></li>
			<li class="appointkit-step-nav__item" data-step="3"><?php esc_html_e( 'Date', 'slotkit' ); ?></li>
			<li class="appointkit-step-nav__item" data-step="4"><?php esc_html_e( 'Time', 'slotkit' ); ?></li>
			<li class="appointkit-step-nav__item" data-step="5"><?php esc_html_e( 'Details', 'slotkit' ); ?></li>
			<li class="appointkit-step-nav__item" data-step="6"><?php esc_html_e( 'Confirm', 'slotkit' ); ?></li>
		</ol>
	</div>

	<!-- Step 1: Service selection -->
	<div class="appointkit-step" data-step="1">
		<h3><?php esc_html_e( 'Select a Service', 'slotkit' ); ?></h3>
		<div class="appointkit-service-list" role="list" aria-label="<?php esc_attr_e( 'Available services', 'slotkit' ); ?>">
			<p class="appointkit-loading"><?php esc_html_e( 'Loading services…', 'slotkit' ); ?></p>
		</div>
	</div>

	<!-- Step 2: Staff selection -->
	<div class="appointkit-step" data-step="2" hidden>
		<h3><?php esc_html_e( 'Select a Staff Member', 'slotkit' ); ?></h3>
		<div class="appointkit-staff-list" role="list" aria-label="<?php esc_attr_e( 'Available staff', 'slotkit' ); ?>">
			<p class="appointkit-loading"><?php esc_html_e( 'Loading staff…', 'slotkit' ); ?></p>
		</div>
	</div>

	<!-- Step 3: Date selection -->
	<div class="appointkit-step" data-step="3" hidden>
		<h3><?php esc_html_e( 'Select a Date', 'slotkit' ); ?></h3>
		<div class="appointkit-datepicker-container">
			<input type="date" class="appointkit-datepicker"
				aria-label="<?php esc_attr_e( 'Select appointment date', 'slotkit' ); ?>"
				min="<?php echo esc_attr( gmdate( 'Y-m-d' ) ); ?>">
		</div>
	</div>

	<!-- Step 4: Time slot selection -->
	<div class="appointkit-step" data-step="4" hidden>
		<h3><?php esc_html_e( 'Select a Time', 'slotkit' ); ?></h3>
		<div class="appointkit-slots" role="list" aria-label="<?php esc_attr_e( 'Available time slots', 'slotkit' ); ?>">
			<p class="appointkit-loading"><?php esc_html_e( 'Loading available times…', 'slotkit' ); ?></p>
		</div>
		<p class="appointkit-note" style="font-size:12px;color:#888;">
			<?php esc_html_e( 'Times shown in your local timezone.', 'slotkit' ); ?>
		</p>
	</div>

	<!-- Step 5: Customer details -->
	<div class="appointkit-step" data-step="5" hidden>
		<h3><?php esc_html_e( 'Your Details', 'slotkit' ); ?></h3>
		<form class="appointkit-details-form" novalidate>
			<div class="appointkit-field">
				<label for="appointkit-name"><?php esc_html_e( 'Full Name', 'slotkit' ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="appointkit-name" name="customer_name" required
					autocomplete="name"
					aria-required="true">
			</div>
			<div class="appointkit-field">
				<label for="appointkit-email"><?php esc_html_e( 'Email Address', 'slotkit' ); ?> <span aria-hidden="true">*</span></label>
				<input type="email" id="appointkit-email" name="customer_email" required
					autocomplete="email"
					aria-required="true">
			</div>
			<div class="appointkit-field">
				<label for="appointkit-phone"><?php esc_html_e( 'Phone Number', 'slotkit' ); ?></label>
				<input type="tel" id="appointkit-phone" name="customer_phone"
					autocomplete="tel">
			</div>
			<div class="appointkit-field">
				<label for="appointkit-notes"><?php esc_html_e( 'Notes (optional)', 'slotkit' ); ?></label>
				<textarea id="appointkit-notes" name="notes" rows="3"></textarea>
			</div>
			<?php do_action( 'appointkit_booking_form_extra_fields' ); ?>
		</form>
	</div>

	<!-- Step 6: Confirmation + Payment -->
	<div class="appointkit-step" data-step="6" hidden>
		<h3><?php esc_html_e( 'Confirm Your Booking', 'slotkit' ); ?></h3>
		<div class="appointkit-summary"></div>

		<?php if ( appointkit_stripe_is_configured() ) : ?>
		<div class="appointkit-payment" id="appointkit-payment-section">
			<h4><?php esc_html_e( 'Payment', 'slotkit' ); ?></h4>
			<div id="appointkit-stripe-element" aria-label="<?php esc_attr_e( 'Credit card field', 'slotkit' ); ?>"></div>
			<div id="appointkit-stripe-errors" role="alert" aria-live="polite"></div>
		</div>
		<?php endif; ?>

		<div class="appointkit-actions">
			<button type="button" class="appointkit-btn appointkit-btn--back"><?php esc_html_e( '← Back', 'slotkit' ); ?></button>
			<button type="button" class="appointkit-btn appointkit-btn--primary" id="appointkit-submit">
				<?php if ( appointkit_stripe_is_configured() ) : ?>
					<?php esc_html_e( 'Pay & Confirm', 'slotkit' ); ?>
				<?php else : ?>
					<?php esc_html_e( 'Confirm Booking', 'slotkit' ); ?>
				<?php endif; ?>
			</button>
		</div>
		<div class="appointkit-form-errors" role="alert" aria-live="polite"></div>
	</div>

	<!-- Success state -->
	<div class="appointkit-success" hidden>
		<div class="appointkit-success__icon" aria-hidden="true">✓</div>
		<h3><?php esc_html_e( 'Booking Confirmed!', 'slotkit' ); ?></h3>
		<p><?php esc_html_e( 'A confirmation email has been sent to you.', 'slotkit' ); ?></p>
		<div class="appointkit-success__details"></div>
	</div>

</div>
