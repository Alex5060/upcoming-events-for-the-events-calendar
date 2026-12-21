<?php
/**
 * Plugin Name:       Alex TEC Components
 * Plugin URI:        https://github.com/Alex5060/TEC-events-block
 * Description:       Reusable components for The Events Calendar: upcoming events grid or list, and a hero header for single events.
 * Version:           3.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  the-events-calendar
 * Author:            Alex5060
 * Author URI:        https://github.com/Alex5060
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       alex-tec-components
 * Domain Path:       /languages
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

define( 'ALEX_TEC_COMPONENTS_VERSION', '3.0.0' );
define( 'ALEX_TEC_COMPONENTS_FILE', __FILE__ );
define( 'ALEX_TEC_COMPONENTS_PATH', plugin_dir_path( __FILE__ ) );
define( 'ALEX_TEC_COMPONENTS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Loads the modules once The Events Calendar is available.
 */
function alex_tec_components_boot() {
	if ( ! class_exists( 'Tribe__Events__Main' ) ) {
		if ( is_admin() ) {
			add_action( 'admin_notices', 'alex_tec_components_dependency_notice' );
		}

		return;
	}

	require_once ALEX_TEC_COMPONENTS_PATH . 'includes/functions.php';
	require_once ALEX_TEC_COMPONENTS_PATH . 'modules/upcoming-events/upcoming-events.php';
	require_once ALEX_TEC_COMPONENTS_PATH . 'modules/single-event-hero/single-event-hero.php';
}
add_action( 'plugins_loaded', 'alex_tec_components_boot', 20 );

/**
 * Loads the bundled translations.
 *
 * Translations from translate.wordpress.org are loaded automatically and take
 * precedence; the bundled files only matter for installs outside the
 * WordPress.org directory.
 */
function alex_tec_components_load_textdomain() {
	load_plugin_textdomain(
		'alex-tec-components',
		false,
		dirname( plugin_basename( ALEX_TEC_COMPONENTS_FILE ) ) . '/languages'
	);
}
add_action( 'init', 'alex_tec_components_load_textdomain' );

/**
 * Explains why the modules are inactive instead of deactivating the plugin.
 */
function alex_tec_components_dependency_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__(
			'Alex TEC Components is installed, but its modules stay inactive until The Events Calendar is installed and activated.',
			'alex-tec-components'
		)
	);
}
