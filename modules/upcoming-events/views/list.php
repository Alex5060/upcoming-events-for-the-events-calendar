<?php
/**
 * Vue en liste des événements.
 *
 * @var int[]                $events Événements.
 * @var array<string, mixed> $atts Attributs.
 * @var string[]             $classes Classes du composant.
 *
 * @package Alex_TEC_Components
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( implode( ' ', array_unique( $classes ) ) ); ?>">
	<?php if ( $atts['heading'] ) : ?>
		<header class="alex-tec-events__header clair-events__header">
			<h3 class="alex-tec-events__title clair-events__title"><?php echo esc_html( $atts['heading'] ); ?></h3>
		</header>
	<?php endif; ?>

	<?php if ( ! $events ) : ?>
		<div class="alex-tec-events__empty clair-events__empty">
			<?php esc_html_e( 'Aucun événement à venir pour le moment.', 'alex-tec-components' ); ?>
		</div>
	<?php else : ?>
		<ul class="alex-tec-events__list clair-events__list">
			<?php foreach ( $events as $event_id ) : ?>
				<li class="alex-tec-event-row clair-event-row<?php echo $this->is_featured_event( $event_id ) ? ' is-featured' : ''; ?>">
					<a class="alex-tec-event-row__link clair-event-row__link" href="<?php echo esc_url( get_permalink( $event_id ) ); ?>">
						<span class="alex-tec-event-row__when clair-event-row__when">
							<span class="alex-tec-event-row__date clair-event-row__date">
								<?php echo esc_html( $this->format_event_date( $event_id, $atts['date_format'] ) ); ?>
							</span>
							<?php $time_label = $this->format_event_time_range( $event_id ); ?>
							<?php if ( $time_label ) : ?>
								<span class="alex-tec-event-row__time clair-event-row__time"><?php echo esc_html( $time_label ); ?></span>
							<?php endif; ?>
						</span>
						<span class="alex-tec-event-row__title clair-event-row__title"><?php echo esc_html( get_the_title( $event_id ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $atts['button_url'] ) : ?>
		<div class="alex-tec-events__cta clair-events__cta">
			<a class="alex-tec-events__button clair-events__button wp-element-button ast-button button" href="<?php echo esc_url( $atts['button_url'] ); ?>">
				<?php echo esc_html( $atts['button_label'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
