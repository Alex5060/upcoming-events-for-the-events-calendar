<?php
/**
 * Upcoming events: list view.
 *
 * Override by copying this file to
 * `your-theme/upcoming-events-for-the-events-calendar/list.php`.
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
		<ul class="uetec-events__list">
			<?php foreach ( $events as $uetec_event_id ) : ?>
				<li class="<?php echo esc_attr( 'uetec-event-row' . ( $this->is_featured_event( $uetec_event_id ) ? ' is-featured' : '' ) ); ?>">
					<a class="uetec-event-row__link" href="<?php echo esc_url( get_permalink( $uetec_event_id ) ); ?>">
						<span class="uetec-event-row__when">
							<span class="uetec-event-row__date">
								<?php echo esc_html( $this->format_event_date( $uetec_event_id, $atts['date_format'] ) ); ?>
							</span>
							<?php $uetec_time_label = $this->format_event_time_range( $uetec_event_id, $time_format ); ?>
							<?php if ( $uetec_time_label ) : ?>
								<span class="uetec-event-row__time"><?php echo esc_html( $uetec_time_label ); ?></span>
							<?php endif; ?>
						</span>
						<span class="uetec-event-row__title"><?php echo esc_html( get_the_title( $uetec_event_id ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $atts['button_url'] ) : ?>
		<div class="uetec-events__cta">
			<a class="<?php echo esc_attr( implode( ' ', $button_classes ) ); ?>" href="<?php echo esc_url( $atts['button_url'] ); ?>">
				<?php echo esc_html( $atts['button_label'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
