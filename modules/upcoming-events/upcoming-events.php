<?php
/**
 * Bootstrap of the upcoming events module.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/class-upcoming-events-shortcode.php';

Alex_TEC_Upcoming_Events_Shortcode::instance();

/**
 * Renders the upcoming events shortcode.
 *
 * Public callback: a theme can register its own shortcode name with it, e.g.
 * `add_shortcode( 'my_events', 'alex_tec_render_upcoming_events' );`.
 *
 * @param array<string, mixed>|string $atts          Shortcode attributes.
 * @param string|null                 $content       Unused enclosed content.
 * @param string                      $shortcode_tag Shortcode name that was called.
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
