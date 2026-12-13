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
				<img
					class="sad-hero__logo"
					src="<?php echo esc_url( $sad_logo_url ); ?>"
					alt="<?php echo esc_attr( SAD_COMPANY_NAME . ' — Official Brand Emblem' ); ?>"
					width="<?php echo esc_attr( (string) SAD_HERO_LOGO_WIDTH ); ?>"
					height="<?php echo esc_attr( (string) SAD_HERO_LOGO_HEIGHT ); ?>"
					fetchpriority="high"
				/>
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
			</div>
		</div>
	</div>
</section>
