<?php
/**
 * Shortcodes des événements à venir.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;

/**
 * Affiche une sélection des prochains événements TEC.
 */
class Alex_TEC_Upcoming_Events_Shortcode {

	const SHORTCODE        = 'alex_tec_events';
	const LEGACY_SHORTCODE = 'clair_events';

	/**
	 * Instance partagée.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Retourne l'instance partagée.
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
	 * Enregistre les deux noms de shortcode.
	 */
	private function __construct() {
		add_shortcode( self::SHORTCODE, array( $this, 'render_shortcode' ) );
		add_shortcode( self::LEGACY_SHORTCODE, array( $this, 'render_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Charge la feuille légère du module.
	 */
	public function enqueue_assets() {
		wp_enqueue_style(
			'alex-tec-upcoming-events',
			ALEX_TEC_COMPONENTS_URL . 'modules/upcoming-events/assets/upcoming-events.css',
			array(),
			ALEX_TEC_COMPONENTS_VERSION
		);
	}

	/**
	 * Produit le rendu du shortcode.
	 *
	 * @param array<string, mixed> $atts Attributs fournis à WordPress.
	 * @param string|null          $content Contenu interne inutilisé.
	 * @param string               $shortcode_tag Nom réellement appelé.
	 * @return string
	 */
	public function render_shortcode( $atts, $content = null, $shortcode_tag = '' ) {
		unset( $content );

		$atts = shortcode_atts(
			array(
				'count'          => 3,
				'cats'           => '',
				'heading'        => '',
				'button_url'     => '',
				'button_label'   => __( 'Voir tout l’agenda', 'alex-tec-components' ),
				'class'          => '',
				'layout'         => 'grid',
				'date_format'    => 'j F',
				'show_excerpt'   => 0,
				'featured_first' => 1,
				'tags'           => '',
			),
			(array) $atts,
			$shortcode_tag ? $shortcode_tag : self::SHORTCODE
		);

		$count          = max( 1, min( 20, absint( $atts['count'] ) ) );
		$cat_slugs      = $this->sanitize_slugs( $atts['cats'] );
		$tag_slugs      = $this->sanitize_slugs( $atts['tags'] );
		$layout         = in_array( $atts['layout'], array( 'grid', 'list' ), true ) ? $atts['layout'] : 'grid';
		$featured_first = 1 === absint( $atts['featured_first'] );
		$events         = $this->get_upcoming_events( $count, $cat_slugs, $tag_slugs, $featured_first );
		$custom_classes = preg_split( '/\s+/', trim( (string) $atts['class'] ) );
		$classes        = array(
			'alex-tec-events',
			'alex-tec-events--' . $layout,
			'clair-events',
			'clair-events--' . $layout,
		);

		foreach ( (array) $custom_classes as $custom_class ) {
			$custom_class = sanitize_html_class( $custom_class );

			if ( $custom_class ) {
				$classes[] = $custom_class;
			}
		}

		$view = __DIR__ . '/../views/' . $layout . '.php';

		ob_start();
		require $view;
		return (string) ob_get_clean();
	}

	/**
	 * Nettoie une liste de slugs séparés par des virgules.
	 *
	 * @param mixed $value Valeur du shortcode.
	 * @return string[]
	 */
	private function sanitize_slugs( $value ) {
		return array_values(
			array_filter(
				array_map(
					'sanitize_title',
					array_map( 'trim', explode( ',', (string) $value ) )
				)
			)
		);
	}

	/**
	 * Retourne les identifiants des prochains événements.
	 *
	 * @param int      $count Nombre maximum.
	 * @param string[] $cat_slugs Catégories TEC.
	 * @param string[] $tag_slugs Étiquettes WordPress.
	 * @param bool     $featured_first Place les événements mis en avant en tête.
	 * @return int[]
	 */
	private function get_upcoming_events( $count, array $cat_slugs, array $tag_slugs, $featured_first ) {
		$args = array(
			'post_type'           => 'tribe_events',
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
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		$tax_query = $this->build_tax_query( $cat_slugs, $tag_slugs );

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
	 * Construit les filtres taxonomiques utiles.
	 *
	 * @param string[] $cat_slugs Catégories.
	 * @param string[] $tag_slugs Étiquettes.
	 * @return array<int|string, mixed>
	 */
	private function build_tax_query( array $cat_slugs, array $tag_slugs ) {
		$tax_query = array();

		if ( $cat_slugs ) {
			$tax_query[] = array(
				'taxonomy' => 'tribe_events_cat',
				'field'    => 'slug',
				'terms'    => $cat_slugs,
				'operator' => 'IN',
			);
		}

		if ( $tag_slugs ) {
			$tax_query[] = array(
				'taxonomy' => 'post_tag',
				'field'    => 'slug',
				'terms'    => $tag_slugs,
				'operator' => 'IN',
			);
		}

		if ( count( $tax_query ) > 1 ) {
			$tax_query['relation'] = 'AND';
		}

		return $tax_query;
	}

	/**
	 * Exécute une requête d'identifiants.
	 *
	 * @param array<string, mixed> $args Paramètres WP_Query.
	 * @return int[]
	 */
	private function run_query( array $args ) {
		$query = new WP_Query( $args );
		return is_array( $query->posts ) ? array_map( 'intval', $query->posts ) : array();
	}

	/**
	 * Indique si TEC a marqué l'événement comme mis en avant.
	 *
	 * @param int $event_id Identifiant.
	 * @return bool
	 */
	public function is_featured_event( $event_id ) {
		return '1' === get_post_meta( $event_id, '_tribe_featured', true );
	}

	/**
	 * Formate la date de début.
	 *
	 * @param int    $event_id Identifiant.
	 * @param string $format Format WordPress.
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
	 * Formate la plage horaire.
	 *
	 * @param int $event_id Identifiant.
	 * @return string
	 */
	public function format_event_time_range( $event_id ) {
		if ( function_exists( 'tribe_get_start_date' ) && function_exists( 'tribe_get_end_date' ) ) {
			$start = tribe_get_start_date( $event_id, false, 'H:i' );
			$end   = tribe_get_end_date( $event_id, false, 'H:i' );
		} else {
			$start_meta = get_post_meta( $event_id, '_EventStartDate', true );
			$end_meta   = get_post_meta( $event_id, '_EventEndDate', true );
			$start_time = $start_meta ? strtotime( $start_meta ) : false;
			$end_time   = $end_meta ? strtotime( $end_meta ) : false;
			$start      = $start_time ? date_i18n( 'H:i', $start_time ) : '';
			$end        = $end_time ? date_i18n( 'H:i', $end_time ) : '';
		}

		if ( ! $start || ! $end ) {
			return '';
		}

		$start = str_replace( ':', 'h', $start );
		$end   = str_replace( ':', 'h', $end );

		return $start === $end ? $start : $start . ' – ' . $end;
	}
}
