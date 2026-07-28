<?php
/**
 * Plugin Name:       Alex TEC Components
 * Plugin URI:        https://github.com/Alex5060/TEC-events-block
 * Description:       Composants réutilisables pour The Events Calendar : événements à venir et hero des événements.
 * Version:           2.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  the-events-calendar
 * Author:            Alex
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       alex-tec-components
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

define( 'ALEX_TEC_COMPONENTS_VERSION', '2.0.0' );
define( 'ALEX_TEC_COMPONENTS_FILE', __FILE__ );
define( 'ALEX_TEC_COMPONENTS_PATH', plugin_dir_path( __FILE__ ) );
define( 'ALEX_TEC_COMPONENTS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Charge les composants lorsque The Events Calendar est disponible.
 */
function alex_tec_components_boot() {
	load_plugin_textdomain(
		'alex-tec-components',
		false,
		dirname( plugin_basename( ALEX_TEC_COMPONENTS_FILE ) ) . '/languages'
	);

	if ( ! class_exists( 'Tribe__Events__Main' ) ) {
		if ( is_admin() ) {
			add_action( 'admin_notices', 'alex_tec_components_dependency_notice' );
		}

		return;
	}

	require_once ALEX_TEC_COMPONENTS_PATH . 'modules/upcoming-events/upcoming-events.php';
	require_once ALEX_TEC_COMPONENTS_PATH . 'modules/single-event-hero/single-event-hero.php';
}
add_action( 'plugins_loaded', 'alex_tec_components_boot', 20 );

/**
 * Signale la dépendance sans désactiver brutalement l'extension.
 */
function alex_tec_components_dependency_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__(
			'Alex TEC Components est installé, mais ses modules restent inactifs tant que The Events Calendar n’est pas installé et activé.',
			'alex-tec-components'
		)
	);
}
