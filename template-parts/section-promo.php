<?php
/**
 * Section 5: Promo / News
 *
 * Displays at least 2 admin-editable demo promotional / news entries (FR-08, TC-09).
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo   = sad_get_demo_content();
$sad_sec    = $sad_demo['promo_section'];
$sad_promos = sad_get_promo_items();
?>

<section id="promo" class="sad-section sad-promo" aria-labelledby="sad-promo-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_sec['eyebrow'] ); ?></p>
			<h2 id="sad-promo-title" class="sad-section__title">
				<?php sad_e_pair( $sad_sec['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
			<p class="sad-section__subtitle"><?php sad_e_pair( $sad_sec['subtitle'] ); ?></p>
		</div>

		<div class="sad-promo-grid">
			<?php foreach ( $sad_promos as $promo ) : ?>
				<article class="sad-card sad-promo-card">
					<div class="sad-promo-card__media">
						<span class="sad-badge sad-badge--demo">
							<?php echo sad_bi_html( $promo['tag_id'], $promo['tag_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<img
							src="<?php echo esc_url( $promo['image_url'] ); ?>"
							alt="<?php echo esc_attr( $promo['title_id'] ); ?>"
							width="800"
							height="480"
							loading="lazy"
							decoding="async"
							data-sad-lightbox
							data-title-id="<?php echo esc_attr( $promo['title_id'] ); ?>"
							data-title-en="<?php echo esc_attr( $promo['title_en'] ); ?>"
							data-caption-id="<?php echo esc_attr( $promo['summary_id'] ); ?>"
							data-caption-en="<?php echo esc_attr( $promo['summary_en'] ); ?>"
						/>
					</div>
					<div class="sad-promo-card__body">
						<p class="sad-promo-card__period">
							<?php echo sad_bi_html( $promo['period_id'], $promo['period_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</p>
						<h3 class="sad-promo-card__title">
							<a href="<?php echo esc_url( $promo['permalink'] ); ?>">
								<?php echo sad_bi_html( $promo['title_id'], $promo['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</h3>
						<p class="sad-promo-card__summary">
							<?php echo sad_bi_html( $promo['summary_id'], $promo['summary_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</p>
						<a class="sad-link-arrow" href="<?php echo esc_url( $promo['permalink'] ); ?>">
							<?php sad_e( 'read_more' ); ?> &rarr;
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
