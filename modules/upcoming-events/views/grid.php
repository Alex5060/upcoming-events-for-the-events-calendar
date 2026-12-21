<?php
/**
 * Upcoming events: grid view.
 *
 * Override by copying this file to
 * `your-theme/alex-tec-components/upcoming-events/grid.php`.
 *
 * @var int[]                $events         Event IDs.
 * @var array<string, mixed> $atts           Sanitized shortcode attributes.
 * @var string[]             $classes        Wrapper classes.
 * @var string[]             $button_classes Button classes.
 * @var string               $time_format    PHP time format.
 * @var Alex_TEC_Upcoming_Events_Shortcode $this Component instance.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( $atts['heading'] ) : ?>
		<header class="alex-tec-events__header">
			<h3 class="alex-tec-events__title"><?php echo esc_html( $atts['heading'] ); ?></h3>
		</header>
	<?php endif; ?>

	<?php if ( ! $events ) : ?>
		<div class="alex-tec-events__empty">
			<?php esc_html_e( 'No upcoming events at the moment.', 'alex-tec-components' ); ?>
		</div>
	<?php else : ?>
		<div class="alex-tec-events__grid">
			<?php foreach ( $events as $alex_tec_event_id ) : ?>
				<?php
				$alex_tec_permalink = get_permalink( $alex_tec_event_id );
				$alex_tec_thumbnail = get_the_post_thumbnail(
					$alex_tec_event_id,
					'medium_large',
					array(
						'class'   => 'alex-tec-event__thumb',
						'loading' => 'lazy',
					)
				);
				$alex_tec_terms     = get_the_terms( $alex_tec_event_id, 'tribe_events_cat' );
				$alex_tec_excerpt   = ! empty( $atts['show_excerpt'] )
					? wp_trim_words( get_the_excerpt( $alex_tec_event_id ), 22 )
					: '';
				$alex_tec_featured  = $this->is_featured_event( $alex_tec_event_id );
				?>
				<article class="<?php echo esc_attr( 'alex-tec-event ' . ( $alex_tec_thumbnail ? 'alex-tec-event--has-thumb' : 'alex-tec-event--no-thumb' ) . ( $alex_tec_featured ? ' is-featured' : '' ) ); ?>">
					<a class="alex-tec-event__link" href="<?php echo esc_url( $alex_tec_permalink ); ?>">
						<?php if ( $alex_tec_thumbnail ) : ?>
							<div class="alex-tec-event__media"><?php echo wp_kses_post( $alex_tec_thumbnail ); ?></div>
						<?php endif; ?>

						<div class="alex-tec-event__body">
							<div class="alex-tec-event__date">
								<?php echo esc_html( $this->format_event_date( $alex_tec_event_id, $atts['date_format'] ) ); ?>
							</div>
							<h4 class="alex-tec-event__title"><?php echo esc_html( get_the_title( $alex_tec_event_id ) ); ?></h4>

							<?php if ( ! is_wp_error( $alex_tec_terms ) && $alex_tec_terms ) : ?>
								<div class="alex-tec-event__badges">
									<?php foreach ( $alex_tec_terms as $alex_tec_term ) : ?>
										<span class="alex-tec-event__badge"><?php echo esc_html( $alex_tec_term->name ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( $alex_tec_excerpt ) : ?>
								<div class="alex-tec-event__excerpt"><?php echo esc_html( $alex_tec_excerpt ); ?></div>
							<?php endif; ?>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $atts['button_url'] ) : ?>
		<div class="alex-tec-events__cta">
			<a class="<?php echo esc_attr( implode( ' ', $button_classes ) ); ?>" href="<?php echo esc_url( $atts['button_url'] ); ?>">
				<?php echo esc_html( $atts['button_label'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
