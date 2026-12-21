<?php
/**
 * Upcoming events shortcode.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

/**
 * Displays a selection of upcoming The Events Calendar events.
 */
class Alex_TEC_Upcoming_Events_Shortcode {

	const POST_TYPE    = 'tribe_events';
	const SHORTCODE    = 'alex-tec-upcoming-events';
	const STYLE_HANDLE = 'alex-tec-upcoming-events';

	/**
	 * Shared instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Returns the shared instance.
	 *
	 * @return self
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Registers the module hooks.
	 */
	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	/**
	 * Registers the stylesheet and enqueues it in the head when the current
	 * post content uses the shortcode.
	 *
	 * Elsewhere (widgets, templates), the stylesheet is enqueued when the
	 * shortcode renders and is printed in the footer.
	 */
	public function register_assets() {
		wp_register_style(
			self::STYLE_HANDLE,
			ALEX_TEC_COMPONENTS_URL . 'modules/upcoming-events/assets/upcoming-events.css',
			array(),
			ALEX_TEC_COMPONENTS_VERSION
		);

		if ( $this->current_post_uses_shortcode() ) {
			wp_enqueue_style( self::STYLE_HANDLE );
		}
	}

	/**
	 * Tells whether the current singular post contains the shortcode or any
	 * alias registered with the same callback.
	 *
	 * @return bool
	 */
	private function current_post_uses_shortcode() {
		global $shortcode_tags;

		$post = is_singular() ? get_queried_object() : null;

		if ( ! $post instanceof WP_Post || false === strpos( $post->post_content, '[' ) ) {
			return false;
		}

		foreach ( (array) $shortcode_tags as $tag => $callback ) {
			if (
				( self::SHORTCODE === $tag || 'alex_tec_render_upcoming_events' === $callback )
				&& has_shortcode( $post->post_content, $tag )
			) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Renders the shortcode.
	 *
	 * @param array<string, mixed> $atts          Shortcode attributes.
	 * @param string|null          $content       Unused enclosed content.
	 * @param string               $shortcode_tag Shortcode name that was called.
	 * @return string
	 */
	public function render_shortcode( $atts, $content = null, $shortcode_tag = '' ) {
		unset( $content );

		$atts = shortcode_atts(
			array(
				'count'             => 3,
				'taxonomies'        => '',
				'taxonomy_relation' => 'AND',
				'heading'           => '',
				'button_url'        => '',
				'button_label'      => __( 'View all events', 'alex-tec-components' ),
				'class'             => '',
				'layout'            => 'grid',
				'date_format'       => 'j F',
				'time_format'       => '',
				'show_excerpt'      => 0,
				'featured_first'    => 1,
			),
			(array) $atts,
			$shortcode_tag ? $shortcode_tag : self::SHORTCODE
		);

		$taxonomy_relation = strtoupper( sanitize_text_field( $atts['taxonomy_relation'] ) );

		if ( ! in_array( $taxonomy_relation, array( 'AND', 'OR' ), true ) ) {
			$taxonomy_relation = 'AND';
		}

		$count          = max( 1, min( 20, absint( $atts['count'] ) ) );
		$tax_query      = $this->build_tax_query( $atts['taxonomies'], $taxonomy_relation );
		$layout         = in_array( $atts['layout'], array( 'grid', 'list' ), true ) ? $atts['layout'] : 'grid';
		$featured_first = 1 === absint( $atts['featured_first'] );
		$events         = $this->get_upcoming_events( $count, $tax_query, $featured_first );
		$time_format    = '' !== trim( (string) $atts['time_format'] )
			? sanitize_text_field( $atts['time_format'] )
			: (string) get_option( 'time_format' );
		$custom_classes = preg_split( '/\s+/', trim( (string) $atts['class'] ) );
		$classes        = array(
			'alex-tec-events',
			'alex-tec-events--' . $layout,
		);

		foreach ( (array) $custom_classes as $custom_class ) {
			$custom_class = sanitize_html_class( $custom_class );

			if ( $custom_class ) {
				$classes[] = $custom_class;
			}
		}

		/**
		 * Filters the CSS classes of the component wrapper.
		 *
		 * @param string[]             $classes Classes.
		 * @param array<string, mixed> $atts    Sanitized shortcode attributes.
		 */
		$classes = array_unique( array_map( 'sanitize_html_class', (array) apply_filters( 'alex_tec_upcoming_events_classes', $classes, $atts ) ) );

		/**
		 * Filters the CSS classes of the optional button.
		 *
		 * @param string[]             $button_classes Classes.
		 * @param array<string, mixed> $atts           Sanitized shortcode attributes.
		 */
		$button_classes = array_unique(
			array_map(
				'sanitize_html_class',
				(array) apply_filters(
					'alex_tec_upcoming_events_button_classes',
					array( 'alex-tec-events__button', 'wp-element-button' ),
					$atts
				)
			)
		);

		wp_enqueue_style( self::STYLE_HANDLE );

		ob_start();
		require alex_tec_components_locate_view( 'upcoming-events', $layout );
		$html = (string) ob_get_clean();

		/**
		 * Filters the rendered HTML of the component.
		 *
		 * @param string               $html   Rendered HTML.
		 * @param array<string, mixed> $atts   Sanitized shortcode attributes.
		 * @param int[]                $events Displayed event IDs.
		 */
		return (string) apply_filters( 'alex_tec_upcoming_events_html', $html, $atts, $events );
	}

	/**
	 * Sanitizes a comma-separated list of slugs.
	 *
	 * @param mixed $value Raw value.
	 * @return string[]
	 */
	private function sanitize_slugs( $value ) {
		return array_values(
			array_unique(
				array_filter(
					array_map(
						'sanitize_title',
						array_map( 'trim', explode( ',', (string) $value ) )
					)
				)
			)
		);
	}

	/**
	 * Parses filters written as "taxonomy:term-1,term-2|other-taxonomy:term".
	 *
	 * Invalid blocks and taxonomies not attached to events are ignored.
	 * Repeated blocks for the same taxonomy are merged.
	 *
	 * @param mixed  $value     Value of the `taxonomies` attribute.
	 * @param string $post_type Post type to filter.
	 * @return array<string, string[]>
	 */
	public function parse_taxonomy_filters( $value, $post_type = self::POST_TYPE ) {
		$filters = array();

		foreach ( explode( '|', (string) $value ) as $block ) {
			$parts = explode( ':', trim( $block ), 2 );

			if ( 2 !== count( $parts ) ) {
				continue;
			}

			$taxonomy = sanitize_key( trim( $parts[0] ) );
			$terms     = $this->sanitize_slugs( $parts[1] );

			if (
				! $taxonomy
				|| ! $terms
				|| ! taxonomy_exists( $taxonomy )
				|| ! is_object_in_taxonomy( $post_type, $taxonomy )
			) {
				continue;
			}

			$existing_terms       = isset( $filters[ $taxonomy ] ) ? $filters[ $taxonomy ] : array();
			$filters[ $taxonomy ] = array_values( array_unique( array_merge( $existing_terms, $terms ) ) );
		}

		return $filters;
	}

	/**
	 * Returns the IDs of the next events.
	 *
	 * Events marked "Hide from event listings" in The Events Calendar are
	 * excluded.
	 *
	 * @param int                      $count          Maximum number of events.
	 * @param array<int|string, mixed> $tax_query      Taxonomy filters.
	 * @param bool                     $featured_first Put featured events first.
	 * @return int[]
	 */
	private function get_upcoming_events( $count, array $tax_query, $featured_first ) {
		$args = array(
			'post_type'           => self::POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'fields'              => 'ids',
			'orderby'             => 'meta_value',
			'order'               => 'ASC',
			'meta_key'            => '_EventStartDate',
			'meta_query'          => array(
				array(
					'key'     => '_EventStartDate',
					'value'   => current_time( 'mysql' ),
					'compare' => '>=',
					'type'    => 'DATETIME',
				),
				array(
					'relation' => 'OR',
					array(
						'key'     => '_EventHideFromUpcoming',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_EventHideFromUpcoming',
						'value'   => 'yes',
						'compare' => '!=',
					),
				),
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		if ( $tax_query ) {
			$args['tax_query'] = $tax_query;
		}

		if ( ! $featured_first ) {
			return $this->run_query( $args );
		}

		$featured_args                       = $args;
		$featured_args['meta_query'][]       = array(
			'key'     => '_tribe_featured',
			'value'   => '1',
			'compare' => '=',
		);
		$featured_ids                        = $this->run_query( $featured_args );

		if ( count( $featured_ids ) >= $count ) {
			return array_slice( $featured_ids, 0, $count );
		}

		$normal_args                   = $args;
		$normal_args['posts_per_page'] = $count - count( $featured_ids );
		$normal_args['post__not_in']   = $featured_ids;
		$normal_args['meta_query'][]   = array(
			'relation' => 'OR',
			array(
				'key'     => '_tribe_featured',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => '_tribe_featured',
				'value'   => '1',
				'compare' => '!=',
			),
		);

		return array_values( array_merge( $featured_ids, $this->run_query( $normal_args ) ) );
	}

	/**
	 * Builds the taxonomy query.
	 *
	 * @param mixed  $taxonomy_value    Multi-taxonomy filter syntax.
	 * @param string $taxonomy_relation Relation between taxonomies.
	 * @return array<int|string, mixed>
	 */
	private function build_tax_query( $taxonomy_value, $taxonomy_relation ) {
		$tax_query = array(
			'relation' => $taxonomy_relation,
		);
		$filters   = $this->parse_taxonomy_filters( $taxonomy_value );

		foreach ( $filters as $taxonomy => $terms ) {
			if ( ! $terms ) {
				continue;
			}

			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $terms,
				'operator' => 'IN',
			);
		}

		return count( $tax_query ) > 1 ? $tax_query : array();
	}

	/**
	 * Runs an ID-only query.
	 *
	 * @param array<string, mixed> $args WP_Query arguments.
	 * @return int[]
	 */
	private function run_query( array $args ) {
		$query = new WP_Query( $args );
		return is_array( $query->posts ) ? array_map( 'intval', $query->posts ) : array();
	}

	/**
	 * Tells whether The Events Calendar marks the event as featured.
	 *
	 * @param int $event_id Event ID.
	 * @return bool
	 */
	public function is_featured_event( $event_id ) {
		return '1' === get_post_meta( $event_id, '_tribe_featured', true );
	}

	/**
	 * Formats the start date.
	 *
	 * @param int    $event_id Event ID.
	 * @param string $format   PHP date format.
	 * @return string
	 */
	public function format_event_date( $event_id, $format ) {
		if ( function_exists( 'tribe_get_start_date' ) ) {
			return (string) tribe_get_start_date( $event_id, false, $format );
		}

		$start = get_post_meta( $event_id, '_EventStartDate', true );
		$time  = $start ? strtotime( $start ) : false;

		return $time ? date_i18n( $format, $time ) : '';
	}

	/**
	 * Formats the time range, e.g. "2:00 pm – 4:00 pm".
	 *
	 * All-day events return an empty string.
	 *
	 * @param int    $event_id Event ID.
	 * @param string $format   PHP time format.
	 * @return string
	 */
	public function format_event_time_range( $event_id, $format = '' ) {
		$format = $format ? $format : (string) get_option( 'time_format' );

		if ( function_exists( 'tribe_event_is_all_day' ) && tribe_event_is_all_day( $event_id ) ) {
			return '';
		}

		if ( function_exists( 'tribe_get_start_date' ) && function_exists( 'tribe_get_end_date' ) ) {
			$start = (string) tribe_get_start_date( $event_id, false, $format );
			$end   = (string) tribe_get_end_date( $event_id, false, $format );
		} else {
			$start_meta = get_post_meta( $event_id, '_EventStartDate', true );
			$end_meta   = get_post_meta( $event_id, '_EventEndDate', true );
			$start_time = $start_meta ? strtotime( $start_meta ) : false;
			$end_time   = $end_meta ? strtotime( $end_meta ) : false;
			$start      = $start_time ? date_i18n( $format, $start_time ) : '';
			$end        = $end_time ? date_i18n( $format, $end_time ) : '';
		}

		if ( ! $start || ! $end ) {
			return '';
		}

		return $start === $end ? $start : $start . ' – ' . $end;
	}
}
