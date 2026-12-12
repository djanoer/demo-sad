<?php
/**
 * Section 7: Contact
 *
 * Displays verified factory address, interactive map at verified coordinates
 * (-8.510322, 115.07106), verified LinkedIn link, clearly-marked placeholder
 * email & WhatsApp fields, and an accessible contact form with explicit
 * success and failure messages (FR-10, FR-13, FR-17, TC-11, TC-14, TC-18).
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo       = sad_get_demo_content();
$sad_contact    = $sad_demo['contact'];
$sad_map_embed  = sad_get_map_embed_url();
$sad_map_link   = sad_get_map_external_url();
$map_title_pair = sad_ui_pair( 'map_title' );
$name_ph        = sad_ui_pair( 'form_name_ph' );
$email_ph       = sad_ui_pair( 'form_email_ph' );
$msg_ph         = sad_ui_pair( 'form_message_ph' );
?>

<section id="contact" class="sad-section sad-contact" aria-labelledby="sad-contact-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_contact['eyebrow'] ); ?></p>
			<h2 id="sad-contact-title" class="sad-section__title">
				<?php sad_e_pair( $sad_contact['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
			<p class="sad-section__subtitle"><?php sad_e_pair( $sad_contact['subtitle'] ); ?></p>
		</div>

		<div class="sad-contact__grid">
			<!-- Left column: Verified info + Map -->
			<div class="sad-contact__info">
				<div class="sad-card sad-contact-card">
					<dl class="sad-contact-list">
						<div class="sad-contact-list__item">
							<dt><?php sad_e_pair( $sad_contact['address_label'] ); ?></dt>
							<dd>
								<address class="sad-address"><?php echo esc_html( SAD_VERIFIED_ADDRESS ); ?></address>
								<span class="sad-coords">
									<?php echo esc_html( sprintf( '%.6f, %.5f', SAD_MAP_LAT, SAD_MAP_LNG ) ); ?>
								</span>
							</dd>
						</div>

						<div class="sad-contact-list__item">
							<dt><?php sad_e_pair( $sad_contact['linkedin_label'] ); ?></dt>
							<dd>
								<a
									class="sad-inline-link"
									href="<?php echo esc_url( SAD_LINKEDIN_URL ); ?>"
									target="_blank"
									rel="noopener noreferrer"
								>
									<?php echo esc_html( SAD_LINKEDIN_DISPLAY ); ?> &#8599;
								</a>
							</dd>
						</div>

						<div class="sad-contact-list__item sad-contact-list__item--placeholder">
							<dt>
								<?php sad_e_pair( $sad_contact['email_label'] ); ?>
								<span class="sad-badge sad-badge--placeholder"><?php sad_e( 'badge_placeholder' ); ?></span>
							</dt>
							<dd class="sad-placeholder-text">
								<?php sad_e_pair( $sad_contact['email_placeholder'] ); ?>
							</dd>
						</div>

						<div class="sad-contact-list__item sad-contact-list__item--placeholder">
							<dt>
								<?php sad_e_pair( $sad_contact['wa_label'] ); ?>
								<span class="sad-badge sad-badge--placeholder"><?php sad_e( 'badge_placeholder' ); ?></span>
							</dt>
							<dd class="sad-placeholder-text">
								<?php sad_e_pair( $sad_contact['wa_placeholder'] ); ?>
							</dd>
						</div>
					</dl>
				</div>

				<div class="sad-card sad-map-card">
					<div class="sad-map-card__frame">
						<iframe
							src="<?php echo esc_url( $sad_map_embed ); ?>"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
							<?php echo sad_bi_attr( 'title', $map_title_pair['id'], $map_title_pair['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						></iframe>
					</div>
					<div class="sad-map-card__footer">
						<span class="sad-map-card__coords">
							<?php echo esc_html( sprintf( 'Tabanan, Bali (%.6f, %.5f)', SAD_MAP_LAT, SAD_MAP_LNG ) ); ?>
						</span>
						<a
							class="sad-link-arrow"
							href="<?php echo esc_url( $sad_map_link ); ?>"
							target="_blank"
							rel="noopener noreferrer"
						>
							<?php sad_e( 'map_open_external' ); ?> &#8599;
						</a>
					</div>
				</div>
			</div>

			<!-- Right column: Accessible Contact Form -->
			<div class="sad-card sad-contact-form-card">
				<h3 class="sad-contact-form-card__title"><?php sad_e( 'form_title' ); ?></h3>
				<ul class="sad-trust-strip sad-trust-strip--compact" aria-label="Verified credentials before contact">
					<li class="sad-trust-strip__item"><?php sad_e( 'trust_est_badge' ); ?></li>
					<li class="sad-trust-strip__item"><?php sad_e( 'trust_nppbkc_badge' ); ?></li>
					<li class="sad-trust-strip__item"><?php sad_e( 'trust_europe_badge' ); ?></li>
				</ul>
				<p class="sad-contact-form-card__note"><?php sad_e_pair( $sad_contact['form_note'] ); ?></p>

				<form id="sad-contact-form" class="sad-form" method="post" novalidate>
					<!-- Anti-spam honeypot field -->
					<div class="sad-hp" aria-hidden="true">
						<label for="sad-website-hp">Website</label>
						<input type="text" id="sad-website-hp" name="website_hp" tabindex="-1" autocomplete="off" />
					</div>

					<div class="sad-form__field">
						<label class="sad-form__label" for="sad-contact-name">
							<?php sad_e( 'form_name' ); ?> <span aria-hidden="true">*</span>
						</label>
						<input
							type="text"
							id="sad-contact-name"
							name="name"
							class="sad-form__input"
							required
							autocomplete="name"
							<?php echo sad_bi_attr( 'placeholder', $name_ph['id'], $name_ph['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						/>
					</div>

					<div class="sad-form__field">
						<label class="sad-form__label" for="sad-contact-email">
							<?php sad_e( 'form_email' ); ?> <span aria-hidden="true">*</span>
						</label>
						<input
							type="email"
							id="sad-contact-email"
							name="email"
							class="sad-form__input"
							required
							autocomplete="email"
							<?php echo sad_bi_attr( 'placeholder', $email_ph['id'], $email_ph['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						/>
					</div>

					<div class="sad-form__field">
						<label class="sad-form__label" for="sad-contact-topic">
							<?php sad_e( 'form_topic' ); ?>
						</label>
						<select id="sad-contact-topic" name="topic" class="sad-form__select">
							<?php
							$t_amdk = sad_ui_pair( 'form_topic_amdk' );
							$t_suad = sad_ui_pair( 'form_topic_suade' );
							$t_gen  = sad_ui_pair( 'form_topic_general' );
							?>
							<option value="amdk" data-label-id="<?php echo esc_attr( $t_amdk['id'] ); ?>" data-label-en="<?php echo esc_attr( $t_amdk['en'] ); ?>">
								<?php echo esc_html( $t_amdk['id'] ); ?>
							</option>
							<option value="suade" data-label-id="<?php echo esc_attr( $t_suad['id'] ); ?>" data-label-en="<?php echo esc_attr( $t_suad['en'] ); ?>">
								<?php echo esc_html( $t_suad['id'] ); ?>
							</option>
							<option value="general" data-label-id="<?php echo esc_attr( $t_gen['id'] ); ?>" data-label-en="<?php echo esc_attr( $t_gen['en'] ); ?>">
								<?php echo esc_html( $t_gen['id'] ); ?>
							</option>
						</select>
					</div>

					<div class="sad-form__field">
						<label class="sad-form__label" for="sad-contact-message">
							<?php sad_e( 'form_message' ); ?> <span aria-hidden="true">*</span>
						</label>
						<textarea
							id="sad-contact-message"
							name="message"
							rows="5"
							class="sad-form__textarea"
							required
							<?php echo sad_bi_attr( 'placeholder', $msg_ph['id'], $msg_ph['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						></textarea>
					</div>

					<div id="sad-form-status" class="sad-form__status" role="status" aria-live="polite" hidden></div>

					<button type="submit" class="sad-btn sad-btn--primary sad-btn--full" data-sad-submit-btn>
						<?php sad_e( 'form_submit' ); ?>
					</button>
				</form>
			</div>
		</div>
	</div>
</section>
