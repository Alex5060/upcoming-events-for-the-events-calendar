<?php
/**
 * Bootstrap du module des événements à venir.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/class-upcoming-events-shortcode.php';

Alex_TEC_Upcoming_Events_Shortcode::instance();
