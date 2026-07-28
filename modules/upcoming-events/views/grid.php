<?php
/**
 * Vue en grille des événements.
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
		<div class="alex-tec-events__grid clair-events__grid">
			<?php foreach ( $events as $event_id ) : ?>
				<?php
				$permalink = get_permalink( $event_id );
				$thumbnail = get_the_post_thumbnail(
					$event_id,
					'medium_large',
					array(
						'class'   => 'alex-tec-event__thumb clair-event__thumb',
						'loading' => 'lazy',
					)
				);
				$terms      = get_the_terms( $event_id, 'tribe_events_cat' );
				$excerpt    = ! empty( $atts['show_excerpt'] )
					? wp_trim_words( get_the_excerpt( $event_id ), 22 )
					: '';
				$featured   = $this->is_featured_event( $event_id );
				?>
				<article class="alex-tec-event clair-event <?php echo $thumbnail ? 'alex-tec-event--has-thumb clair-event--has-thumb' : 'alex-tec-event--no-thumb clair-event--no-thumb'; ?><?php echo $featured ? ' is-featured' : ''; ?>">
					<a class="alex-tec-event__link clair-event__link" href="<?php echo esc_url( $permalink ); ?>">
						<?php if ( $thumbnail ) : ?>
							<div class="alex-tec-event__media clair-event__media"><?php echo wp_kses_post( $thumbnail ); ?></div>
						<?php endif; ?>

						<div class="alex-tec-event__body clair-event__body">
							<div class="alex-tec-event__date clair-event__date">
								<?php echo esc_html( $this->format_event_date( $event_id, $atts['date_format'] ) ); ?>
							</div>
							<h4 class="alex-tec-event__title clair-event__title"><?php echo esc_html( get_the_title( $event_id ) ); ?></h4>

							<?php if ( ! is_wp_error( $terms ) && $terms ) : ?>
								<div class="alex-tec-event__badges clair-event__badges">
									<?php foreach ( $terms as $term ) : ?>
										<span class="alex-tec-event__badge clair-event__badge"><?php echo esc_html( $term->name ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( $excerpt ) : ?>
								<div class="alex-tec-event__excerpt clair-event__excerpt"><?php echo esc_html( $excerpt ); ?></div>
							<?php endif; ?>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $atts['button_url'] ) : ?>
		<div class="alex-tec-events__cta clair-events__cta">
			<a class="alex-tec-events__button clair-events__button wp-element-button ast-button button" href="<?php echo esc_url( $atts['button_url'] ); ?>">
				<?php echo esc_html( $atts['button_label'] ); ?>
			</a>
		</div>
	<?php endif; ?>
</section>
