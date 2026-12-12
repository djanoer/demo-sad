<?php
/**
 * Section 1: Hero
 *
 * First screen answers in seconds: what the company is, who it serves,
 * why it is credible, and what to do next — one dominant focal point,
 * one primary Gold CTA, verified trust proof, and quiet display controls.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo     = sad_get_demo_content();
$sad_hero     = $sad_demo['hero'];
$sad_logo_url = sad_get_logo_url();
?>

<section id="hero" class="sad-section sad-hero" aria-labelledby="sad-hero-title">
	<div class="sad-container">
		<div class="sad-hero__grid">
			<div class="sad-hero__emblem">
				<div class="sad-hero__logo-frame">
					<img
						class="sad-hero__logo"
						src="<?php echo esc_url( $sad_logo_url ); ?>"
						alt="<?php echo esc_attr( SAD_COMPANY_NAME . ' — Official Brand Emblem' ); ?>"
						width="260"
						height="357"
						fetchpriority="high"
					/>
				</div>
			</div>

			<div class="sad-hero__content">
				<div class="sad-hero__kicker">
					<span class="sad-badge sad-badge--demo"><?php sad_e( 'badge_demo' ); ?></span>
					<p class="sad-eyebrow"><?php sad_e_pair( $sad_hero['eyebrow'] ); ?></p>
				</div>

				<h1 id="sad-hero-title" class="sad-hero__title">
					<?php sad_e_pair( $sad_hero['headline'] ); ?>
				</h1>

				<div class="sad-ornament" aria-hidden="true">
					<span class="sad-ornament__line"></span>
					<span class="sad-ornament__star">&#10022;</span>
					<span class="sad-ornament__line"></span>
				</div>

				<p class="sad-hero__tagline">
					<?php sad_e_pair( $sad_hero['tagline'] ); ?>
				</p>

				<div class="sad-hero__actions">
					<a class="sad-btn sad-btn--primary" href="#products">
						<?php sad_e_pair( $sad_hero['cta_primary'] ); ?>
					</a>
					<a class="sad-btn sad-btn--ghost" href="#story">
						<?php sad_e_pair( $sad_hero['cta_secondary'] ); ?> &rarr;
					</a>
				</div>

				<ul class="sad-trust-strip" aria-label="Verified company credentials">
					<li class="sad-trust-strip__item"><?php sad_e( 'trust_est_badge' ); ?></li>
					<li class="sad-trust-strip__item"><?php sad_e( 'trust_nppbkc_badge' ); ?></li>
					<li class="sad-trust-strip__item"><?php sad_e( 'trust_europe_badge' ); ?></li>
				</ul>

				<div class="sad-hero__toggles" aria-label="Quick display controls">
					<span class="sad-hero__toggles-label">
						<?php echo sad_bi_html( 'Tampilan:', 'Display:' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div class="sad-lang-toggle" role="group" aria-label="Hero language switcher">
						<button type="button" class="sad-lang-toggle__btn" data-sad-set-lang="id" aria-pressed="true">ID</button>
						<button type="button" class="sad-lang-toggle__btn" data-sad-set-lang="en" aria-pressed="false">EN</button>
					</div>
					<button
						type="button"
						class="sad-theme-toggle"
						data-sad-theme-toggle
						aria-pressed="false"
					>
						<span class="sad-theme-toggle__icon sad-theme-toggle__icon--moon" aria-hidden="true">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
						</span>
						<span class="sad-theme-toggle__icon sad-theme-toggle__icon--sun" aria-hidden="true">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
						</span>
						<span class="sad-theme-toggle__label sad-theme-toggle__label--dark"><?php sad_e( 'theme_to_dark' ); ?></span>
						<span class="sad-theme-toggle__label sad-theme-toggle__label--light"><?php sad_e( 'theme_to_light' ); ?></span>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>
