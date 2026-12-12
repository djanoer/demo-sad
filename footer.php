<?php
/**
 * Theme Footer Template
 *
 * Displays the real brand logo (assets/logo-sad2.png), verified address &
 * LinkedIn link, responsible drinking notice, and DEMO status disclosure.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_logo_url  = sad_get_logo_url();
$sad_nav_items = sad_get_nav_items();
$sad_home_url  = trailingslashit( home_url( '/' ) );
?>
</main>

<footer class="sad-footer" role="contentinfo">
	<div class="sad-container">
		<div class="sad-footer__cta">
			<p class="sad-footer__cta-text"><?php sad_e( 'footer_cta_prompt' ); ?></p>
			<a class="sad-btn sad-btn--primary" href="<?php echo esc_url( $sad_home_url . '#contact' ); ?>">
				<?php sad_e( 'cta_contact_us' ); ?>
			</a>
		</div>

		<div class="sad-footer__grid">
			<div class="sad-footer__brand">
				<img
					class="sad-footer__logo"
					src="<?php echo esc_url( $sad_logo_url ); ?>"
					alt="<?php echo esc_attr( SAD_COMPANY_NAME . ' Logo' ); ?>"
					width="92"
					height="126"
					loading="lazy"
					decoding="async"
				/>
				<div>
					<p class="sad-footer__company"><?php echo esc_html( SAD_COMPANY_NAME ); ?></p>
					<p class="sad-footer__tagline"><?php sad_e( 'footer_tagline' ); ?></p>
					<span class="sad-badge sad-badge--demo"><?php sad_e( 'badge_demo' ); ?></span>
				</div>
			</div>

			<div class="sad-footer__nav">
				<h2 class="sad-footer__heading">
					<?php echo sad_bi_html( 'Navigasi Seksi', 'Section Navigation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
				<ul class="sad-footer__links">
					<?php foreach ( $sad_nav_items as $nav_item ) : ?>
						<li>
							<a href="<?php echo esc_url( $sad_home_url . '#' . $nav_item['id'] ); ?>">
								<?php echo sad_bi_html( $nav_item['label_id'], $nav_item['label_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="sad-footer__info">
				<h2 class="sad-footer__heading">
					<?php echo sad_bi_html( 'Informasi Terverifikasi', 'Verified Information' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
				<p class="sad-footer__address"><?php echo esc_html( SAD_VERIFIED_ADDRESS ); ?></p>
				<p class="sad-footer__link-row">
					<a href="<?php echo esc_url( SAD_LINKEDIN_URL ); ?>" target="_blank" rel="noopener noreferrer">
						LinkedIn: <?php echo esc_html( SAD_LINKEDIN_DISPLAY ); ?>
					</a>
				</p>
			</div>
		</div>

		<div class="sad-footer__bottom">
			<p class="sad-footer__notice"><?php sad_e( 'footer_responsible' ); ?></p>
			<p class="sad-footer__demo-note"><?php sad_e( 'footer_demo_status' ); ?></p>
			<p class="sad-footer__copy">
				&copy; <?php echo esc_html( (string) gmdate( 'Y' ) ); ?> <?php echo esc_html( SAD_COMPANY_NAME ); ?> ·
				<?php echo sad_bi_html( 'Est. ' . SAD_ESTABLISHED_YEAR . ' · Tabanan, Bali', 'Est. ' . SAD_ESTABLISHED_YEAR . ' · Tabanan, Bali' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</p>
		</div>
	</div>
</footer>

<!-- Shared Accessible Gallery Lightbox -->
<div
	id="sad-lightbox"
	class="sad-lightbox"
	role="dialog"
	aria-modal="true"
	aria-labelledby="sad-lightbox-title"
	hidden
>
	<div class="sad-lightbox__backdrop" data-sad-lightbox-close></div>
	<div class="sad-lightbox__dialog">
		<button
			type="button"
			class="sad-lightbox__close"
			data-sad-lightbox-close
			<?php
			$close_pair = sad_ui_pair( 'lightbox_close' );
			echo sad_bi_attr( 'aria-label', $close_pair['id'], $close_pair['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		>
			&times;
		</button>
		<figure class="sad-lightbox__figure">
			<div class="sad-lightbox__stage">
				<button
					type="button"
					class="sad-lightbox__nav sad-lightbox__nav--prev"
					data-sad-lightbox-prev
					hidden
					<?php
					$lb_prev_pair = sad_ui_pair( 'lightbox_prev' );
					echo sad_bi_attr( 'aria-label', $lb_prev_pair['id'], $lb_prev_pair['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				>
					<span aria-hidden="true">&#8249;</span>
				</button>
				<img id="sad-lightbox-img" class="sad-lightbox__img" src="" alt="" />
				<button
					type="button"
					class="sad-lightbox__nav sad-lightbox__nav--next"
					data-sad-lightbox-next
					hidden
					<?php
					$lb_next_pair = sad_ui_pair( 'lightbox_next' );
					echo sad_bi_attr( 'aria-label', $lb_next_pair['id'], $lb_next_pair['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				>
					<span aria-hidden="true">&#8250;</span>
				</button>
			</div>
			<figcaption class="sad-lightbox__caption">
				<div class="sad-lightbox__caption-head">
					<strong id="sad-lightbox-title"></strong>
					<span id="sad-lightbox-counter" class="sad-lightbox__counter" aria-live="polite" hidden></span>
				</div>
				<p id="sad-lightbox-desc"></p>
			</figcaption>
		</figure>
	</div>
</div>

<?php
$sad_top_pair = sad_ui_pair( 'back_to_top' );
?>
<button
	type="button"
	id="sad-back-to-top"
	class="sad-back-to-top"
	hidden
	<?php echo sad_bi_attr( 'aria-label', $sad_top_pair['id'], $sad_top_pair['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
>
	<span class="sad-back-to-top__arrow" aria-hidden="true">&uarr;</span>
	<span class="sad-back-to-top__label sad-sr-only"><?php sad_e( 'back_to_top' ); ?></span>
</button>

<?php wp_footer(); ?>
</body>
</html>
