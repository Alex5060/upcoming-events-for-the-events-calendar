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

	const POST_TYPE            = 'tribe_events';
	const SHORTCODE            = 'alex-tec-upcoming-events';
	const PREVIOUS_SHORTCODE   = 'alex_tec_events';
	const LEGACY_CATS_TAXONOMY = 'tribe_events_cat';
	const LEGACY_TAGS_TAXONOMY = 'post_tag';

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
	 * Enregistre les hooks du module.
	 */
	private function __construct() {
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
				'count'             => 3,
				'cats'              => '',
				'taxonomies'        => '',
				'taxonomy_relation' => 'AND',
				'heading'           => '',
				'button_url'        => '',
				'button_label'      => __( 'Voir tout l’agenda', 'alex-tec-components' ),
				'class'             => '',
				'layout'            => 'grid',
				'date_format'       => 'j F',
				'show_excerpt'      => 0,
				'featured_first'    => 1,
				'tags'              => '',
			),
			(array) $atts,
			$shortcode_tag ? $shortcode_tag : self::SHORTCODE
		);

		$taxonomy_relation = strtoupper( sanitize_text_field( $atts['taxonomy_relation'] ) );

		if ( ! in_array( $taxonomy_relation, array( 'AND', 'OR' ), true ) ) {
			$taxonomy_relation = 'AND';
		}

		$count          = max( 1, min( 20, absint( $atts['count'] ) ) );
		$tag_slugs      = $this->sanitize_slugs( $atts['tags'] );
		$tax_query      = $this->build_tax_query( $atts['taxonomies'], $atts['cats'], $tag_slugs, $taxonomy_relation );
		$layout         = in_array( $atts['layout'], array( 'grid', 'list' ), true ) ? $atts['layout'] : 'grid';
		$featured_first = 1 === absint( $atts['featured_first'] );
		$events         = $this->get_upcoming_events( $count, $tax_query, $featured_first );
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
	 * Analyse les filtres "taxonomie:terme-1,terme-2|autre-taxonomie:terme".
	 *
	 * Les blocs invalides et les taxonomies non associées aux événements sont
	 * ignorés. Des blocs répétés pour une même taxonomie sont fusionnés.
	 *
	 * @param mixed  $value Valeur de l'attribut taxonomies.
	 * @param string $post_type Type de contenu à filtrer.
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
	 * Retourne les identifiants des prochains événements.
	 *
	 * @param int                      $count Nombre maximum.
	 * @param array<int|string, mixed> $tax_query Filtres taxonomiques.
	 * @param bool                     $featured_first Place les événements mis en avant en tête.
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
	 * Construit les filtres taxonomiques utiles.
	 *
	 * @param mixed    $taxonomy_value Syntaxe multi-taxonomies.
	 * @param mixed    $cats_value Anciennes catégories TEC.
	 * @param string[] $tag_slugs Anciennes étiquettes WordPress.
	 * @param string   $taxonomy_relation Relation entre les taxonomies.
	 * @return array<int|string, mixed>
	 */
	private function build_tax_query( $taxonomy_value, $cats_value, array $tag_slugs, $taxonomy_relation ) {
		$tax_query = array(
			'relation' => $taxonomy_relation,
		);
		$filters   = array();

		if ( '' !== trim( (string) $taxonomy_value ) ) {
			$filters = $this->parse_taxonomy_filters( $taxonomy_value );
		} elseif ( '' !== trim( (string) $cats_value ) ) {
			// Compatibilité avec l'ancien attribut `cats`, désormais déprécié.
			$filters = $this->parse_taxonomy_filters(
				self::LEGACY_CATS_TAXONOMY . ':' . (string) $cats_value
			);
		}

		if (
			$tag_slugs
			&& taxonomy_exists( self::LEGACY_TAGS_TAXONOMY )
			&& is_object_in_taxonomy( self::POST_TYPE, self::LEGACY_TAGS_TAXONOMY )
		) {
			$existing_tags = isset( $filters[ self::LEGACY_TAGS_TAXONOMY ] )
				? $filters[ self::LEGACY_TAGS_TAXONOMY ]
				: array();

			$filters[ self::LEGACY_TAGS_TAXONOMY ] = array_values( array_unique( array_merge( $existing_tags, $tag_slugs ) ) );
		}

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
