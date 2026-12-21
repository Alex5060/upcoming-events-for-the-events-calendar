<?php
/**
 * Upcoming events: grid view.
 *
 * Override by copying this file to
 * `your-theme/upcoming-events-for-the-events-calendar/grid.php`.
 *
 * @var int[]                $events         Event IDs.
 * @var array<string, mixed> $atts           Sanitized shortcode attributes.
 * @var string[]             $classes        Wrapper classes.
 * @var string[]             $button_classes Button classes.
 * @var string               $time_format    PHP time format.
 * @var UETEC_Upcoming_Events $this Component instance.
 *
 * @package Upcoming_Events_For_TEC
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( $atts['heading'] ) : ?>
		<header class="uetec-events__header">
			<h3 class="uetec-events__title"><?php echo esc_html( $atts['heading'] ); ?></h3>
		</header>
	<?php endif; ?>

	<?php if ( ! $events ) : ?>
		<div class="uetec-events__empty">
			<?php esc_html_e( 'No upcoming events at the moment.', 'upcoming-events-for-the-events-calendar' ); ?>
		</div>
	<?php else : ?>
		<div class="uetec-events__grid">
			<?php foreach ( $events as $uetec_event_id ) : ?>
				<?php
				$uetec_permalink = get_permalink( $uetec_event_id );
				$uetec_thumbnail = get_the_post_thumbnail(
					$uetec_event_id,
					'medium_large',
					array(
						'class'   => 'uetec-event__thumb',
						'loading' => 'lazy',
					)
				);
				$uetec_terms     = get_the_terms( $uetec_event_id, 'tribe_events_cat' );
				$uetec_excerpt   = ! empty( $atts['show_excerpt'] )
					? wp_trim_words( get_the_excerpt( $uetec_event_id ), 22 )
					: '';
				$uetec_featured  = $this->is_featured_event( $uetec_event_id );
				?>
				<article class="<?php echo esc_attr( 'uetec-event ' . ( $uetec_thumbnail ? 'uetec-event--has-thumb' : 'uetec-event--no-thumb' ) . ( $uetec_featured ? ' is-featured' : '' ) ); ?>">
					<a class="uetec-event__link" href="<?php echo esc_url( $uetec_permalink ); ?>">
						<?php if ( $uetec_thumbnail ) : ?>
							<div class="uetec-event__media"><?php echo wp_kses_post( $uetec_thumbnail ); ?></div>
						<?php endif; ?>

						<div class="uetec-event__body">
							<div class="uetec-event__date">
								<?php echo esc_html( $this->format_event_date( $uetec_event_id, $atts['date_format'] ) ); ?>
							</div>
							<h4 class="uetec-event__title"><?php echo esc_html( get_the_title( $uetec_event_id ) ); ?></h4>

							<?php if ( ! is_wp_error( $uetec_terms ) && $uetec_terms ) : ?>
								<div class="uetec-event__badges">
									<?php foreach ( $uetec_terms as $uetec_term ) : ?>
										<span class="uetec-event__badge"><?php echo esc_html( $uetec_term->name ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( $uetec_excerpt ) : ?>
								<div class="uetec-event__excerpt"><?php echo esc_html( $uetec_excerpt ); ?></div>
							<?php endif; ?>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $atts['button_url'] ) : ?>
		<div class="uetec-events__cta">
			<a class="<?php echo esc_attr( implode( ' ', $button_classes ) ); ?>" href="<?php echo esc_url( $atts['button_url'] ); ?>">
				<?php echo esc_html( $atts['button_label'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
