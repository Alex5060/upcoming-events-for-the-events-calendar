<?php
/**
 * Helper functions.
 *
 * @package Upcoming_Events_For_TEC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the path of a view, letting the theme override it.
 *
 * A theme (or child theme) can copy a view to
 * `upcoming-events-for-the-events-calendar/<view>.php` to replace it.
 *
 * @param string $view View name without extension, e.g. `grid`.
 * @return string Absolute path of the view to include.
 */
function uetec_locate_view( $view ) {
	$view     = sanitize_key( $view );
	$default  = UETEC_PATH . 'views/' . $view . '.php';
	$override = locate_template( 'upcoming-events-for-the-events-calendar/' . $view . '.php' );
	$path     = $override ? $override : $default;

	/**
	 * Filters the path of a view.
	 *
	 * @param string $path    Path that will be included.
	 * @param string $view    View name.
	 * @param string $default Path of the view shipped with the plugin.
	 */
	$path = (string) apply_filters( 'uetec_view_path', $path, $view, $default );

	return is_readable( $path ) ? $path : $default;
}

/**
 * Renders the upcoming events shortcode.
 *
 * Public callback: a theme can register its own shortcode name with it, e.g.
 * `add_shortcode( 'my_events', 'uetec_render_upcoming_events' );`.
 *
 * @param array<string, mixed>|string $atts          Shortcode attributes.
 * @param string|null                 $content       Unused enclosed content.
 * @param string                      $shortcode_tag Shortcode name that was called.
 * @return string
 */
function uetec_render_upcoming_events( $atts = array(), $content = null, $shortcode_tag = '' ) {
	return UETEC_Upcoming_Events::instance()->render_shortcode(
		(array) $atts,
		$content,
		$shortcode_tag
	);
}
