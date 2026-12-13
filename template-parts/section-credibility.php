<?php
/**
 * Section 6: Credibility (Verified Facts Only — FR-09, TC-10)
 *
 * Displays strictly verified facts: NPPBKC excise licence (29 Oct 2026),
 * European raw-material imports, rally sponsorship, established 2022 in
 * Tabanan, Bali, and verified Untappd / winery records. Zero invented claims.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo = sad_get_demo_content();
$sad_cred = $sad_demo['credibility'];
?>

<section id="credibility" class="sad-section sad-section--tinted sad-credibility sad-reveal--fade" aria-labelledby="sad-credibility-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_cred['eyebrow'] ); ?></p>
			<h2 id="sad-credibility-title" class="sad-section__title">
				<?php sad_e_pair( $sad_cred['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
			<p class="sad-section__subtitle"><?php sad_e_pair( $sad_cred['subtitle'] ); ?></p>
		</div>

		<div class="sad-facts-grid">
			<?php foreach ( $sad_cred['facts'] as $sad_fact_index => $fact ) : ?>
				<article class="sad-card sad-fact-card" style="--sad-reveal-index: <?php echo esc_attr( (string) $sad_fact_index ); ?>;">
					<p class="sad-fact-card__metric">
						<?php echo sad_bi_html( $fact['metric_id'], $fact['metric_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
					<h3 class="sad-fact-card__label">
						<?php echo sad_bi_html( $fact['label_id'], $fact['label_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h3>
					<p class="sad-fact-card__detail">
						<?php echo sad_bi_html( $fact['detail_id'], $fact['detail_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
