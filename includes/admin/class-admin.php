<?php
/**
 * Admin controller — registers menus and enqueues admin assets.
 *
 * @package SlotKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wires up the WordPress admin menu and global admin assets.
 */
class AppointKit_Admin {

	/** @var string */
	private $version;

	public function __construct( $version ) {
		$this->version = $version;
	}

	/**
	 * Run any pending create/update/delete for the current SlotKit screen.
	 *
	 * This is hooked on admin_init, which fires before the admin header is sent.
	 * Doing the work here (rather than inside a page's render()) is what lets the
	 * handlers finish with wp_safe_redirect(): once render() runs, WordPress has
	 * already printed the page and headers can no longer be set.
	 */
	public function handle_requests() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only selects which handler runs; each handler verifies its own nonce.
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';

		$pages = array(
			'appointkit'              => 'AppointKit_Bookings_Page',
			'appointkit-services'     => 'AppointKit_Services_Page',
			'appointkit-staff'        => 'AppointKit_Staff_Page',
			'appointkit-availability' => 'AppointKit_Availability_Page',
			'appointkit-settings'     => 'AppointKit_Settings_Page',
		);

		if ( ! isset( $pages[ $page ] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$handler = new $pages[ $page ]();
		if ( method_exists( $handler, 'handle_request' ) ) {
			$handler->handle_request();
		}
	}

	/**
	 * Register admin menus.
	 */
	public function add_admin_menus() {
		add_menu_page(
			__( 'SlotKit', 'slotkit' ),
			__( 'SlotKit', 'slotkit' ),
			'manage_options',
			'appointkit',
			array( new AppointKit_Bookings_Page(), 'render' ),
			'dashicons-calendar-alt',
			58
		);

		add_submenu_page(
			'appointkit',
			__( 'Bookings', 'slotkit' ),
			__( 'Bookings', 'slotkit' ),
			'manage_options',
			'appointkit',
			array( new AppointKit_Bookings_Page(), 'render' )
		);

		add_submenu_page(
			'appointkit',
			__( 'Calendar', 'slotkit' ),
			__( 'Calendar', 'slotkit' ),
			'manage_options',
			'appointkit-calendar',
			array( new AppointKit_Calendar_View(), 'render' )
		);

		add_submenu_page(
			'appointkit',
			__( 'Services', 'slotkit' ),
			__( 'Services', 'slotkit' ),
			'manage_options',
			'appointkit-services',
			array( new AppointKit_Services_Page(), 'render' )
		);

		add_submenu_page(
			'appointkit',
			__( 'Staff', 'slotkit' ),
			__( 'Staff', 'slotkit' ),
			'manage_options',
			'appointkit-staff',
			array( new AppointKit_Staff_Page(), 'render' )
		);

		add_submenu_page(
			'appointkit',
			__( 'Availability', 'slotkit' ),
			__( 'Availability', 'slotkit' ),
			'manage_options',
			'appointkit-availability',
			array( new AppointKit_Availability_Page(), 'render' )
		);

		add_submenu_page(
			'appointkit',
			__( 'Settings', 'slotkit' ),
			__( 'Settings', 'slotkit' ),
			'manage_options',
			'appointkit-settings',
			array( new AppointKit_Settings_Page(), 'render' )
		);
	}

	/**
	 * Enqueue admin stylesheets on SlotKit pages only.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_styles( $hook ) {
		if ( ! $this->is_appointkit_page( $hook ) ) {
			return;
		}
		wp_enqueue_style(
			'appointkit-admin',
			APPOINTKIT_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			$this->version
		);
	}

	/**
	 * Enqueue admin scripts on SlotKit pages only.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		if ( ! $this->is_appointkit_page( $hook ) ) {
			return;
		}
		wp_enqueue_script(
			'appointkit-admin',
			APPOINTKIT_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			$this->version,
			true
		);
		wp_localize_script(
			'appointkit-admin',
			'appointkitAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'appointkit_admin' ),
				'i18n'    => array(
					'confirmDelete' => __( 'Are you sure you want to delete this?', 'slotkit' ),
				),
			)
		);
	}

	/**
	 * Check if the current page is an SlotKit admin page.
	 *
	 * @param string $hook Admin page hook.
	 * @return bool
	 */
	private function is_appointkit_page( $hook ) {
		$appointkit_hooks = array(
			'toplevel_page_appointkit',
			'appointkit_page_appointkit-calendar',
			'appointkit_page_appointkit-services',
			'appointkit_page_appointkit-staff',
			'appointkit_page_appointkit-availability',
			'appointkit_page_appointkit-settings',
		);
		return in_array( $hook, $appointkit_hooks, true );
	}
}
