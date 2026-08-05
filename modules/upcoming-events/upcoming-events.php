<?php
/**
 * Bootstrap du module des événements à venir.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/class-upcoming-events-shortcode.php';

Alex_TEC_Upcoming_Events_Shortcode::instance();

/**
 * Produit le rendu partagé des shortcodes d'événements à venir.
 *
 * @param array<string, mixed>|string $atts Attributs fournis à WordPress.
 * @param string|null                 $content Contenu interne inutilisé.
 * @param string                      $shortcode_tag Nom réellement appelé.
 * @return string
 */
function alex_tec_render_upcoming_events( $atts = array(), $content = null, $shortcode_tag = '' ) {
	return Alex_TEC_Upcoming_Events_Shortcode::instance()->render_shortcode(
		(array) $atts,
		$content,
		$shortcode_tag
	);
}

add_shortcode(
	Alex_TEC_Upcoming_Events_Shortcode::SHORTCODE,
	'alex_tec_render_upcoming_events'
);

// Compatibilité avec le précédent shortcode public du plugin.
add_shortcode(
	Alex_TEC_Upcoming_Events_Shortcode::PREVIOUS_SHORTCODE,
	'alex_tec_render_upcoming_events'
);
