<?php
/**
 * Section 4: Gallery (Themed Batches Carousel + Floating Batch Viewer)
 *
 * Groups admin-editable gallery images by theme category (one card = one theme).
 * Opening a theme card launches the shared lightbox viewer populated from the
 * card's data-sad-batch JSON (counter, per-photo captions, prev/next, arrow
 * keys, and touch swipe). Without JavaScript, covers remain clean images.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo       = sad_get_demo_content();
$sad_sec        = $sad_demo['gallery_section'];
$sad_batches    = sad_get_gallery_batches();
$sad_total      = count( $sad_batches );
$sad_use_dots   = ( $sad_total <= SAD_GALLERY_DOTS_MAX );
$carousel_label = sad_ui_pair( 'carousel_label' );
$prev_label     = sad_ui_pair( 'carousel_prev' );
$next_label     = sad_ui_pair( 'carousel_next' );
$dots_label     = sad_ui_pair( 'carousel_dots_label' );
?>

<section id="gallery" class="sad-section sad-section--tinted sad-gallery sad-reveal--scale" aria-labelledby="sad-gallery-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_sec['eyebrow'] ); ?></p>
			<h2 id="sad-gallery-title" class="sad-section__title">
				<?php sad_e_pair( $sad_sec['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
			<p class="sad-section__subtitle"><?php sad_e_pair( $sad_sec['subtitle'] ); ?></p>
		</div>

		<div
			class="sad-carousel"
			data-sad-gallery-carousel
			role="region"
			aria-roledescription="carousel"
			<?php echo sad_bi_attr( 'aria-label', $carousel_label['id'], $carousel_label['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		>
			<?php if ( $sad_total > 1 ) : ?>
				<div class="sad-carousel__toolbar">
					<button
						type="button"
						class="sad-carousel__autoplay"
						data-sad-carousel-autoplay
					>
						<span class="sad-carousel__autoplay-icon" aria-hidden="true" data-sad-autoplay-icon>&#10074;&#10074;</span>
						<span data-sad-autoplay-pause-label><?php sad_e( 'carousel_pause' ); ?></span>
						<span data-sad-autoplay-resume-label hidden><?php sad_e( 'carousel_resume' ); ?></span>
					</button>
				</div>
			<?php endif; ?>

			<div class="sad-carousel__viewport" data-sad-carousel-viewport tabindex="0">
				<div class="sad-carousel__track" data-sad-carousel-track>
					<?php foreach ( $sad_batches as $index => $batch ) : ?>
						<?php
						$cover         = $batch['cover'];
						$batch_count   = (int) $batch['count'];
						$batch_payload = array();

						foreach ( $batch['items'] as $photo ) {
							$batch_payload[] = array(
								'src'        => $photo['image_url'],
								'alt'        => sad_is_english_request() ? $photo['title_en'] : $photo['title_id'],
								'title_id'   => $photo['title_id'],
								'title_en'   => $photo['title_en'],
								'caption_id' => $photo['caption_id'],
								'caption_en' => $photo['caption_en'],
							);
						}

						$batch_json    = wp_json_encode( $batch_payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
						$aria_id       = sad_format_gallery_batch_label( $batch_count, $batch['label_id'], false );
						$aria_en       = sad_format_gallery_batch_label( $batch_count, $batch['label_en'], true );
						$count_display = sad_format_gallery_count( $batch_count );
						?>
						<figure
							class="sad-card sad-gallery-card sad-carousel__slide"
							data-sad-carousel-slide="<?php echo esc_attr( (string) $index ); ?>"
							data-sad-gallery-theme="<?php echo esc_attr( $batch['slug'] ); ?>"
							style="--sad-reveal-index: <?php echo esc_attr( (string) $index ); ?>;"
						>
							<button
								type="button"
								class="sad-gallery-card__trigger"
								data-sad-batch="<?php echo esc_attr( (string) $batch_json ); ?>"
								<?php echo sad_bi_attr( 'aria-label', $aria_id, $aria_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							>
								<span class="sad-gallery-card__media">
									<span class="sad-badge sad-badge--demo sad-gallery-card__count">
										<?php echo esc_html( $count_display ); ?>
									</span>
									<img
										class="sad-gallery-card__img"
										src="<?php echo esc_url( $cover['image_url'] ); ?>"
										<?php echo sad_bi_attr( 'alt', $cover['title_id'], $cover['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										width="<?php echo esc_attr( (string) $cover['image_width'] ); ?>"
										height="<?php echo esc_attr( (string) $cover['image_height'] ); ?>"
										loading="lazy"
										decoding="async"
										draggable="false"
									/>
								</span>
								<span class="sad-gallery-card__caption">
									<strong class="sad-gallery-card__title">
										<?php echo sad_bi_html( $batch['label_id'], $batch['label_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</strong>
									<?php if ( '' !== trim( (string) $batch['line_id'] ) ) : ?>
										<span class="sad-gallery-card__desc">
											<?php echo sad_bi_html( $batch['line_id'], $batch['line_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</span>
									<?php endif; ?>
								</span>
							</button>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( $sad_total > 1 ) : ?>
				<div class="sad-carousel__controls">
					<button
						type="button"
						class="sad-carousel__btn sad-carousel__btn--prev"
						data-sad-carousel-prev
						<?php echo sad_bi_attr( 'aria-label', $prev_label['id'], $prev_label['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<span aria-hidden="true">&larr;</span>
					</button>

					<?php if ( $sad_use_dots ) : ?>
						<div
							class="sad-carousel__dots"
							role="tablist"
							<?php echo sad_bi_attr( 'aria-label', $dots_label['id'], $dots_label['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						>
							<?php foreach ( $sad_batches as $index => $batch ) : ?>
								<?php $slide_num = $index + 1; ?>
								<button
									type="button"
									class="sad-carousel__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
									role="tab"
									aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
									data-sad-carousel-dot="<?php echo esc_attr( (string) $index ); ?>"
									<?php
									echo sad_bi_attr(
										'aria-label',
										sprintf( 'Slide %d: %s', $slide_num, $batch['label_id'] ),
										sprintf( 'Slide %d: %s', $slide_num, $batch['label_en'] )
									); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								></button>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<span class="sad-carousel__counter" data-sad-carousel-counter aria-live="polite">
							<?php echo esc_html( sprintf( '1 / %d', $sad_total ) ); ?>
						</span>
					<?php endif; ?>

					<button
						type="button"
						class="sad-carousel__btn sad-carousel__btn--next"
						data-sad-carousel-next
						<?php echo sad_bi_attr( 'aria-label', $next_label['id'], $next_label['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<span aria-hidden="true">&rarr;</span>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
