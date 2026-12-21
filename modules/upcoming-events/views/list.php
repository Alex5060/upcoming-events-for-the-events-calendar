<?php
/**
 * Upcoming events: list view.
 *
 * Override by copying this file to
 * `your-theme/alex-tec-components/upcoming-events/list.php`.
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
		<ul class="alex-tec-events__list">
			<?php foreach ( $events as $alex_tec_event_id ) : ?>
				<li class="<?php echo esc_attr( 'alex-tec-event-row' . ( $this->is_featured_event( $alex_tec_event_id ) ? ' is-featured' : '' ) ); ?>">
					<a class="alex-tec-event-row__link" href="<?php echo esc_url( get_permalink( $alex_tec_event_id ) ); ?>">
						<span class="alex-tec-event-row__when">
							<span class="alex-tec-event-row__date">
								<?php echo esc_html( $this->format_event_date( $alex_tec_event_id, $atts['date_format'] ) ); ?>
							</span>
							<?php $alex_tec_time_label = $this->format_event_time_range( $alex_tec_event_id, $time_format ); ?>
							<?php if ( $alex_tec_time_label ) : ?>
								<span class="alex-tec-event-row__time"><?php echo esc_html( $alex_tec_time_label ); ?></span>
							<?php endif; ?>
						</span>
						<span class="alex-tec-event-row__title"><?php echo esc_html( get_the_title( $alex_tec_event_id ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $atts['button_url'] ) : ?>
		<div class="alex-tec-events__cta">
			<a class="<?php echo esc_attr( implode( ' ', $button_classes ) ); ?>" href="<?php echo esc_url( $atts['button_url'] ); ?>">
				<?php echo esc_html( $atts['button_label'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
