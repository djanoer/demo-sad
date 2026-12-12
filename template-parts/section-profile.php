<?php
/**
 * Section: Company Profile ("Profil Perusahaan" / "Company Profile")
 *
 * Placed immediately after Brand Story ("Cerita Kami"). Presents a concise,
 * scannable corporate overview grounded strictly in verified facts — zero
 * invented claims, people, numbers, or facility photos.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo     = sad_get_demo_content();
$sad_profile  = $sad_demo['profile'];
$sad_logo_url = sad_get_logo_url();
?>

<section id="profile" class="sad-section sad-profile" aria-labelledby="sad-profile-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_profile['eyebrow'] ); ?></p>
			<h2 id="sad-profile-title" class="sad-section__title">
				<?php sad_e_pair( $sad_profile['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
			<p class="sad-section__subtitle"><?php sad_e_pair( $sad_profile['intro'] ); ?></p>
		</div>

		<div class="sad-profile-facts">
			<?php foreach ( $sad_profile['facts'] as $fact ) : ?>
				<article class="sad-card sad-profile-fact">
					<p class="sad-profile-fact__label">
						<?php echo sad_bi_html( $fact['label_id'], $fact['label_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
					<h3 class="sad-profile-fact__value">
						<?php echo sad_bi_html( $fact['value_id'], $fact['value_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h3>
					<p class="sad-profile-fact__note">
						<?php echo sad_bi_html( $fact['note_id'], $fact['note_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="sad-card sad-profile-overview">
			<div class="sad-profile-overview__emblem">
				<img
					class="sad-profile-overview__logo"
					src="<?php echo esc_url( $sad_logo_url ); ?>"
					alt="<?php echo esc_attr( SAD_COMPANY_NAME . ' Logo' ); ?>"
					width="88"
					height="121"
					loading="lazy"
					decoding="async"
				/>
			</div>
			<div class="sad-profile-overview__body">
				<p class="sad-profile-overview__text"><?php sad_e_pair( $sad_profile['summary'] ); ?></p>
				<dl class="sad-profile-overview__meta">
					<div>
						<dt><?php sad_e_pair( $sad_profile['address_lbl'] ); ?></dt>
						<dd><?php echo esc_html( SAD_VERIFIED_ADDRESS ); ?></dd>
					</div>
					<div>
						<dt><?php sad_e_pair( $sad_profile['social_lbl'] ); ?></dt>
						<dd>
							<a
								class="sad-inline-link"
								href="<?php echo esc_url( SAD_LINKEDIN_URL ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							>
								<?php echo esc_html( SAD_LINKEDIN_DISPLAY ); ?>&nbsp;&#8599;
							</a>
						</dd>
					</div>
				</dl>
			</div>
		</div>
	</div>
</section>
