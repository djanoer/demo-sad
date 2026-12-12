<?php
/**
 * Section 4: Gallery (Swipeable Carousel + Clickable Lightbox)
 *
 * Displays at least 6 admin-editable demo gallery images with bilingual captions.
 * Supports touch swipe, mouse drag, previous/next buttons, dot indicators, and
 * keyboard left/right arrows while preserving the multi-column desktop look.
 * Without JavaScript, images render as plain <img> elements with no broken links.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo        = sad_get_demo_content();
$sad_sec         = $sad_demo['gallery_section'];
$sad_gallery     = sad_get_gallery_items();
$sad_total       = count( $sad_gallery );
$carousel_label  = sad_ui_pair( 'carousel_label' );
$prev_label      = sad_ui_pair( 'carousel_prev' );
$next_label      = sad_ui_pair( 'carousel_next' );
$dots_label      = sad_ui_pair( 'carousel_dots_label' );
?>

<section id="gallery" class="sad-section sad-section--tinted sad-gallery" aria-labelledby="sad-gallery-title">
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
					<?php foreach ( $sad_gallery as $index => $item ) : ?>
						<figure
							class="sad-card sad-gallery-card sad-carousel__slide"
							data-sad-carousel-slide="<?php echo esc_attr( (string) $index ); ?>"
						>
							<div class="sad-gallery-card__media">
								<img
									class="sad-gallery-card__img"
									src="<?php echo esc_url( $item['image_url'] ); ?>"
									alt="<?php echo esc_attr( $item['title_id'] ); ?>"
									width="800"
									height="600"
									loading="lazy"
									decoding="async"
									draggable="false"
									data-sad-lightbox
									data-title-id="<?php echo esc_attr( $item['title_id'] ); ?>"
									data-title-en="<?php echo esc_attr( $item['title_en'] ); ?>"
									data-caption-id="<?php echo esc_attr( $item['caption_id'] ); ?>"
									data-caption-en="<?php echo esc_attr( $item['caption_en'] ); ?>"
								/>
							</div>
							<figcaption class="sad-gallery-card__caption">
								<strong class="sad-gallery-card__title">
									<?php echo sad_bi_html( $item['title_id'], $item['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</strong>
								<p class="sad-gallery-card__desc">
									<?php echo sad_bi_html( $item['caption_id'], $item['caption_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
							</figcaption>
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

					<div
						class="sad-carousel__dots"
						role="tablist"
						<?php echo sad_bi_attr( 'aria-label', $dots_label['id'], $dots_label['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php foreach ( $sad_gallery as $index => $item ) : ?>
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
									sprintf( 'Slide %d: %s', $slide_num, $item['title_id'] ),
									sprintf( 'Slide %d: %s', $slide_num, $item['title_en'] )
								); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								?>
							></button>
						<?php endforeach; ?>
					</div>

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
