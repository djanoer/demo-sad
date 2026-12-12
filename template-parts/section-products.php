<?php
/**
 * Section 3: Products (Two Separate Groups: AMDK & 21+ Age-Gated SUADE)
 *
 * - AMDK: 3 generic demo bottled mineral water entries (600 ml, 1.5 L, 19 L).
 * - SUADE: 4 real Untappd-verified beer styles (Table Rye Saison, Blonde,
 *   Raspberry Gose, Island Shadow Porter), hidden behind a 21+ age gate.
 * - Every card displays a visible DEMO / CONTOH badge and NO prices.
 * - Each card links to its own dedicated product detail page.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo       = sad_get_demo_content();
$sad_sec        = $sad_demo['products_section'];
$sad_amdk_items = sad_get_products_by_line( SAD_LINE_AMDK );
$sad_suade_list = sad_get_products_by_line( SAD_LINE_SUADE );
?>

<section id="products" class="sad-section sad-products" aria-labelledby="sad-products-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_sec['eyebrow'] ); ?></p>
			<h2 id="sad-products-title" class="sad-section__title">
				<?php sad_e_pair( $sad_sec['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
			<p class="sad-section__subtitle"><?php sad_e_pair( $sad_sec['disclaimer'] ); ?></p>
		</div>

		<!-- Under-21 redirection status notice (hidden unless visitor declines 21+ age gate) -->
		<div id="sad-age-denied-banner" class="sad-alert sad-alert--info" role="status" aria-live="polite" hidden>
			<p><?php sad_e( 'age_gate_denied_msg' ); ?></p>
		</div>

		<!-- GROUP 1: AMDK (Bottled Mineral Water — All Ages) -->
		<div id="amdk-products" class="sad-product-group sad-product-group--amdk">
			<div class="sad-product-group__header">
				<div>
					<span class="sad-badge sad-badge--line"><?php sad_e( 'badge_all_ages' ); ?></span>
					<p class="sad-product-group__kicker"><?php sad_e_pair( $sad_sec['amdk_label'] ); ?></p>
					<h3 class="sad-product-group__title"><?php sad_e_pair( $sad_sec['amdk_title'] ); ?></h3>
					<p class="sad-product-group__desc"><?php sad_e_pair( $sad_sec['amdk_desc'] ); ?></p>
				</div>
			</div>

			<div class="sad-product-grid">
				<?php foreach ( $sad_amdk_items as $product ) : ?>
					<article class="sad-card sad-product-card">
						<div class="sad-product-card__media">
							<span class="sad-badge sad-badge--demo"><?php sad_e( 'badge_demo' ); ?></span>
							<img
								src="<?php echo esc_url( $product['image_url'] ); ?>"
								alt="<?php echo esc_attr( $product['title_id'] . ' (DEMO)' ); ?>"
								width="600"
								height="450"
								loading="lazy"
								decoding="async"
								data-sad-lightbox
								data-title-id="<?php echo esc_attr( $product['title_id'] ); ?>"
								data-title-en="<?php echo esc_attr( $product['title_en'] ); ?>"
								data-caption-id="<?php echo esc_attr( $product['summary_id'] ); ?>"
								data-caption-en="<?php echo esc_attr( $product['summary_en'] ); ?>"
							/>
						</div>
						<div class="sad-product-card__body">
							<p class="sad-product-card__variant">
								<?php echo sad_bi_html( $product['variant_id'], $product['variant_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</p>
							<h4 class="sad-product-card__title">
								<a href="<?php echo esc_url( $product['permalink'] ); ?>">
									<?php echo sad_bi_html( $product['title_id'], $product['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</h4>
							<p class="sad-product-card__desc">
								<?php echo sad_bi_html( $product['summary_id'], $product['summary_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</p>
							<div class="sad-product-card__footer">
								<span class="sad-product-card__noprice"><?php sad_e( 'badge_no_price' ); ?></span>
								<a class="sad-link-arrow" href="<?php echo esc_url( $product['permalink'] ); ?>">
									<?php sad_e( 'view_product_detail' ); ?> &rarr;
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- GROUP 2: SUADE (Wine, Beer & Spirits — Protected by 21+ Age Gate, FR-05) -->
		<div id="suade-products" class="sad-product-group sad-product-group--suade">
			<div class="sad-product-group__header">
				<div>
					<span class="sad-badge sad-badge--age"><?php sad_e( 'badge_21_plus' ); ?></span>
					<p class="sad-product-group__kicker"><?php sad_e_pair( $sad_sec['suade_label'] ); ?></p>
					<h3 class="sad-product-group__title"><?php sad_e_pair( $sad_sec['suade_title'] ); ?></h3>
					<p class="sad-product-group__desc"><?php sad_e_pair( $sad_sec['suade_desc'] ); ?></p>
				</div>
				<button
					type="button"
					class="sad-btn sad-btn--ghost sad-btn--sm"
					data-sad-age-reset
					hidden
				>
					<?php sad_e( 'age_gate_lock_again' ); ?>
				</button>
			</div>

			<!-- 21+ Age Gate Panel (visible by default; hides SUADE catalogue until confirmed) -->
			<div class="sad-age-gate" data-sad-age-gate-panel>
				<div class="sad-age-gate__inner">
					<span class="sad-badge sad-badge--age"><?php sad_e( 'badge_21_plus' ); ?></span>
					<p class="sad-eyebrow"><?php sad_e( 'age_gate_eyebrow' ); ?></p>
					<h4 class="sad-age-gate__title"><?php sad_e( 'age_gate_title' ); ?></h4>
					<p class="sad-age-gate__body"><?php sad_e( 'age_gate_body' ); ?></p>
					<div class="sad-age-gate__actions">
						<button type="button" class="sad-btn sad-btn--primary" data-sad-age-confirm>
							<?php sad_e( 'age_gate_confirm' ); ?>
						</button>
						<button type="button" class="sad-btn sad-btn--secondary" data-sad-age-decline>
							<?php sad_e( 'age_gate_decline' ); ?>
						</button>
					</div>
				</div>
			</div>

			<!-- Protected SUADE Catalogue (hidden in DOM until visitor confirms 21+) -->
			<div class="sad-suade-protected" data-sad-suade-protected hidden>
				<div class="sad-alert sad-alert--gold" role="status" aria-live="polite">
					<p><?php sad_e( 'age_gate_unlocked' ); ?></p>
				</div>

				<div class="sad-product-grid sad-product-grid--four">
					<?php foreach ( $sad_suade_list as $product ) : ?>
						<article class="sad-card sad-product-card sad-product-card--suade">
							<div class="sad-product-card__media">
								<span class="sad-badge sad-badge--demo"><?php sad_e( 'badge_demo' ); ?></span>
								<span class="sad-badge sad-badge--age sad-badge--corner"><?php sad_e( 'badge_21_plus' ); ?></span>
								<img
									src="<?php echo esc_url( $product['image_url'] ); ?>"
									alt="<?php echo esc_attr( $product['title_id'] . ' (DEMO)' ); ?>"
									width="600"
									height="450"
									loading="lazy"
									decoding="async"
									data-sad-lightbox
									data-title-id="<?php echo esc_attr( $product['title_id'] ); ?>"
									data-title-en="<?php echo esc_attr( $product['title_en'] ); ?>"
									data-caption-id="<?php echo esc_attr( $product['summary_id'] ); ?>"
									data-caption-en="<?php echo esc_attr( $product['summary_en'] ); ?>"
								/>
							</div>
							<div class="sad-product-card__body">
								<p class="sad-product-card__variant">
									<?php echo sad_bi_html( $product['variant_id'], $product['variant_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
								<h4 class="sad-product-card__title">
									<a href="<?php echo esc_url( $product['permalink'] ); ?>">
										<?php echo sad_bi_html( $product['title_id'], $product['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								</h4>
								<p class="sad-product-card__desc">
									<?php echo sad_bi_html( $product['summary_id'], $product['summary_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
								<div class="sad-product-card__footer">
									<span class="sad-product-card__noprice"><?php sad_e( 'badge_no_price' ); ?></span>
									<a class="sad-link-arrow" href="<?php echo esc_url( $product['permalink'] ); ?>">
										<?php sad_e( 'view_product_detail' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<!-- Specific CTA after products -->
		<div class="sad-section-cta">
			<p class="sad-section-cta__text"><?php sad_e( 'products_cta_prompt' ); ?></p>
			<a class="sad-btn sad-btn--primary" href="#contact">
				<?php sad_e( 'cta_contact_us' ); ?>
			</a>
		</div>
	</div>
</section>
