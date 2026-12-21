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
			<?php foreach ( $events as $event_id ) : ?>
				<?php
				$permalink = get_permalink( $event_id );
				$thumbnail = get_the_post_thumbnail(
					$event_id,
					'medium_large',
					array(
						'class'   => 'alex-tec-event__thumb',
						'loading' => 'lazy',
					)
				);
				$terms      = get_the_terms( $event_id, 'tribe_events_cat' );
				$excerpt    = ! empty( $atts['show_excerpt'] )
					? wp_trim_words( get_the_excerpt( $event_id ), 22 )
					: '';
				$featured   = $this->is_featured_event( $event_id );
				?>
				<article class="<?php echo esc_attr( 'alex-tec-event ' . ( $thumbnail ? 'alex-tec-event--has-thumb' : 'alex-tec-event--no-thumb' ) . ( $featured ? ' is-featured' : '' ) ); ?>">
					<a class="alex-tec-event__link" href="<?php echo esc_url( $permalink ); ?>">
						<?php if ( $thumbnail ) : ?>
							<div class="alex-tec-event__media"><?php echo wp_kses_post( $thumbnail ); ?></div>
						<?php endif; ?>

						<div class="alex-tec-event__body">
							<div class="alex-tec-event__date">
								<?php echo esc_html( $this->format_event_date( $event_id, $atts['date_format'] ) ); ?>
							</div>
							<h4 class="alex-tec-event__title"><?php echo esc_html( get_the_title( $event_id ) ); ?></h4>

							<?php if ( ! is_wp_error( $terms ) && $terms ) : ?>
								<div class="alex-tec-event__badges">
									<?php foreach ( $terms as $term ) : ?>
										<span class="alex-tec-event__badge"><?php echo esc_html( $term->name ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( $excerpt ) : ?>
								<div class="alex-tec-event__excerpt"><?php echo esc_html( $excerpt ); ?></div>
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
