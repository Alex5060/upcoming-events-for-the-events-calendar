<?php
/**
 * Plugin Name:       Upcoming Events for The Events Calendar
 * Plugin URI:        https://github.com/Alex5060/upcoming-events-for-the-events-calendar
 * Description:       Upcoming events grid or list for The Events Calendar, filtered by any taxonomy, with featured events first.
 * Version:           4.0.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  the-events-calendar
 * Author:            Alexandre Eeckhout
 * Author URI:        https://profiles.wordpress.org/aeeckhout/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       upcoming-events-for-the-events-calendar
 * Domain Path:       /languages
 *
 * @package Upcoming_Events_For_TEC
 */

defined( 'ABSPATH' ) || exit;

define( 'UETEC_VERSION', '4.0.1' );
define( 'UETEC_MIN_TEC_VERSION', '6.0' );
define( 'UETEC_FILE', __FILE__ );
define( 'UETEC_PATH', plugin_dir_path( __FILE__ ) );
define( 'UETEC_URL', plugin_dir_url( __FILE__ ) );

/**
 * Tells whether a supported version of The Events Calendar is active.
 *
 * @return bool
 */
function uetec_has_supported_tec() {
	return class_exists( 'Tribe__Events__Main' )
		&& defined( 'Tribe__Events__Main::VERSION' )
		&& version_compare( Tribe__Events__Main::VERSION, UETEC_MIN_TEC_VERSION, '>=' )
		&& function_exists( 'tribe_events' );
}

/**
 * Loads the plugin once The Events Calendar is available.
 */
function uetec_boot() {
	if ( ! uetec_has_supported_tec() ) {
		if ( is_admin() ) {
			add_action( 'admin_notices', 'uetec_dependency_notice' );
		}

		return;
	}

	require_once UETEC_PATH . 'includes/functions.php';
	require_once UETEC_PATH . 'includes/class-upcoming-events.php';

	UETEC_Upcoming_Events::instance();

	add_shortcode( UETEC_Upcoming_Events::SHORTCODE, 'uetec_render_upcoming_events' );
}
add_action( 'plugins_loaded', 'uetec_boot', 20 );

/**
 * Loads the bundled translations.
 *
 * Translations from translate.wordpress.org are loaded automatically and take
 * precedence; the bundled files only matter for installs outside the
 * WordPress.org directory.
 */
function uetec_load_textdomain() {
	load_plugin_textdomain(
		'upcoming-events-for-the-events-calendar',
		false,
		dirname( plugin_basename( UETEC_FILE ) ) . '/languages'
	);
}
add_action( 'init', 'uetec_load_textdomain' );

/**
 * Explains why the plugin is inactive instead of deactivating it.
 */
function uetec_dependency_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: %s: minimum version of The Events Calendar, e.g. 6.0. */
				__( 'Upcoming Events for The Events Calendar is installed, but stays inactive until The Events Calendar %s or later is installed and activated.', 'upcoming-events-for-the-events-calendar' ),
				UETEC_MIN_TEC_VERSION
			)
		)
	);
}
