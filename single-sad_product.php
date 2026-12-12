<?php
/**
 * Single Product Detail Template (FR-16, TC-17)
 *
 * Renders a dedicated detail page for any WordPress sad_product CPT entry or
 * fallback demo product (?sad_demo_product=<slug>). Always displays a visible
 * DEMO / CONTOH badge, never displays a price, and enforces the 21+ age gate
 * whenever the product belongs to the SUADE alcohol line (FR-05).
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_product   = null;
$sad_demo_slug = (string) get_query_var( 'sad_demo_product' );

if ( '' !== $sad_demo_slug ) {
	$sad_product = sad_find_demo_product_by_slug( sanitize_title( $sad_demo_slug ) );
} elseif ( have_posts() ) {
	the_post();
	$sad_product = sad_format_product_post( get_the_ID() );
}

if ( ! $sad_product ) {
	status_header( 404 );
	get_template_part( '404' );
	return;
}

$sad_is_suade = ( SAD_LINE_SUADE === $sad_product['line'] );
$sad_related  = array_filter(
	sad_get_products_by_line( $sad_product['line'] ),
	function ( $item ) use ( $sad_product ) {
		return $item['slug'] !== $sad_product['slug'];
	}
);

get_header();
?>

<section class="sad-section sad-detail" aria-labelledby="sad-product-detail-title">
	<div class="sad-container">
		<nav class="sad-breadcrumb" aria-label="Breadcrumb">
			<a class="sad-back-link" href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) . '#products' ); ?>">
				&larr; <?php sad_e( 'back_to_products' ); ?>
			</a>
		</nav>

		<?php if ( $sad_is_suade ) : ?>
			<!-- 21+ Age Gate for direct SUADE product detail access (FR-05, TC-05, TC-06) -->
			<div class="sad-age-gate sad-age-gate--detail" data-sad-age-gate-panel>
				<div class="sad-age-gate__inner">
					<span class="sad-badge sad-badge--age"><?php sad_e( 'badge_21_plus' ); ?></span>
					<p class="sad-eyebrow"><?php sad_e( 'age_gate_eyebrow' ); ?></p>
					<h1 class="sad-age-gate__title"><?php sad_e( 'age_gate_title' ); ?></h1>
					<p class="sad-age-gate__body"><?php sad_e( 'age_gate_body' ); ?></p>
					<div class="sad-age-gate__actions">
						<button type="button" class="sad-btn sad-btn--primary" data-sad-age-confirm>
							<?php sad_e( 'age_gate_confirm' ); ?>
						</button>
						<a
							href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) . '#amdk-products' ); ?>"
							class="sad-btn sad-btn--secondary"
							data-sad-age-decline-link
						>
							<?php sad_e( 'age_gate_decline' ); ?>
						</a>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<article
			class="sad-detail__article"
			<?php echo $sad_is_suade ? 'data-sad-suade-protected hidden' : ''; ?>
		>
			<div class="sad-detail__grid">
				<div class="sad-detail__media">
					<div class="sad-detail__badges">
						<span class="sad-badge sad-badge--demo"><?php sad_e( 'badge_demo' ); ?></span>
						<?php if ( $sad_is_suade ) : ?>
							<span class="sad-badge sad-badge--age"><?php sad_e( 'badge_21_plus' ); ?></span>
						<?php else : ?>
							<span class="sad-badge sad-badge--line"><?php sad_e( 'badge_all_ages' ); ?></span>
						<?php endif; ?>
					</div>
					<img
						class="sad-detail__img"
						src="<?php echo esc_url( $sad_product['image_url'] ); ?>"
						alt="<?php echo esc_attr( $sad_product['title_id'] . ' (DEMO)' ); ?>"
						width="600"
						height="450"
						data-sad-lightbox
						data-title-id="<?php echo esc_attr( $sad_product['title_id'] ); ?>"
						data-title-en="<?php echo esc_attr( $sad_product['title_en'] ); ?>"
						data-caption-id="<?php echo esc_attr( $sad_product['summary_id'] ); ?>"
						data-caption-en="<?php echo esc_attr( $sad_product['summary_en'] ); ?>"
					/>
				</div>

				<div class="sad-detail__content">
					<p class="sad-eyebrow">
						<?php echo sad_bi_html( $sad_product['variant_id'], $sad_product['variant_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>

					<h1 id="sad-product-detail-title" class="sad-detail__title">
						<?php echo sad_bi_html( $sad_product['title_id'], $sad_product['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h1>

					<p class="sad-detail__no-price">
						<?php sad_e( 'badge_no_price' ); ?>
					</p>

					<p class="sad-detail__lead">
						<?php echo sad_bi_html( $sad_product['summary_id'], $sad_product['summary_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>

					<div class="sad-detail__body">
						<p><?php echo sad_bi_html( $sad_product['description_id'], $sad_product['description_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					</div>

					<dl class="sad-detail__specs">
						<div class="sad-detail__spec-row">
							<dt><?php sad_e( 'product_meta_notes' ); ?></dt>
							<dd><?php echo sad_bi_html( $sad_product['notes_id'], $sad_product['notes_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
						</div>
						<div class="sad-detail__spec-row">
							<dt><?php sad_e( 'product_meta_serve' ); ?></dt>
							<dd><?php echo sad_bi_html( $sad_product['serving_id'], $sad_product['serving_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
						</div>
					</dl>

					<div class="sad-notice-box" role="note">
						<?php sad_e( 'product_notice_box' ); ?>
					</div>

					<div class="sad-detail__actions">
						<a class="sad-btn sad-btn--primary" href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) . '#contact' ); ?>">
							<?php echo sad_bi_html( 'Hubungi Kami (Demo)', 'Contact Us (Demo)' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<a class="sad-btn sad-btn--secondary" href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) . '#products' ); ?>">
							<?php sad_e( 'back_to_products' ); ?>
						</a>
					</div>
				</div>
			</div>

			<?php if ( ! empty( $sad_related ) ) : ?>
				<div class="sad-related">
					<h2 class="sad-related__heading"><?php sad_e( 'related_products' ); ?></h2>
					<div class="sad-product-grid">
						<?php foreach ( array_slice( $sad_related, 0, 3 ) as $rel ) : ?>
							<article class="sad-card sad-product-card">
								<div class="sad-product-card__media">
									<span class="sad-badge sad-badge--demo"><?php sad_e( 'badge_demo' ); ?></span>
									<img
										src="<?php echo esc_url( $rel['image_url'] ); ?>"
										alt="<?php echo esc_attr( $rel['title_id'] . ' (DEMO)' ); ?>"
										width="600"
										height="450"
										loading="lazy"
										data-sad-lightbox
										data-title-id="<?php echo esc_attr( $rel['title_id'] ); ?>"
										data-title-en="<?php echo esc_attr( $rel['title_en'] ); ?>"
										data-caption-id="<?php echo esc_attr( $rel['summary_id'] ); ?>"
										data-caption-en="<?php echo esc_attr( $rel['summary_en'] ); ?>"
									/>
								</div>
								<div class="sad-product-card__body">
									<p class="sad-product-card__variant">
										<?php echo sad_bi_html( $rel['variant_id'], $rel['variant_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</p>
									<h3 class="sad-product-card__title">
										<a href="<?php echo esc_url( $rel['permalink'] ); ?>">
											<?php echo sad_bi_html( $rel['title_id'], $rel['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</a>
									</h3>
									<p class="sad-product-card__desc">
										<?php echo sad_bi_html( $rel['summary_id'], $rel['summary_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</p>
									<a class="sad-link-arrow" href="<?php echo esc_url( $rel['permalink'] ); ?>">
										<?php sad_e( 'view_product_detail' ); ?> &rarr;
									</a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</article>
	</div>
</section>

<?php
get_footer();
