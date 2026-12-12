<?php
/**
 * Section 2: Brand Story
 *
 * Introduces PT Sumber Air Dewa (established 2022, Tabanan, Bali) and its
 * three foundational pillars.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_demo  = sad_get_demo_content();
$sad_story = $sad_demo['story'];
?>

<section id="story" class="sad-section sad-section--tinted sad-story" aria-labelledby="sad-story-title">
	<div class="sad-container">
		<div class="sad-section__header">
			<p class="sad-eyebrow"><?php sad_e_pair( $sad_story['eyebrow'] ); ?></p>
			<h2 id="sad-story-title" class="sad-section__title">
				<?php sad_e_pair( $sad_story['heading'] ); ?>
			</h2>
			<div class="sad-ornament sad-ornament--center" aria-hidden="true">
				<span class="sad-ornament__line"></span>
				<span class="sad-ornament__star">&#10022;</span>
				<span class="sad-ornament__line"></span>
			</div>
		</div>

		<div class="sad-story__narrative">
			<p class="sad-story__lead"><?php sad_e_pair( $sad_story['lead'] ); ?></p>
			<p class="sad-story__body"><?php sad_e_pair( $sad_story['body'] ); ?></p>
		</div>

		<div class="sad-pillars">
			<?php foreach ( $sad_story['pillars'] as $pillar ) : ?>
				<article class="sad-card sad-pillar">
					<span class="sad-pillar__num" aria-hidden="true"><?php echo esc_html( $pillar['number'] ); ?></span>
					<h3 class="sad-pillar__title">
						<?php echo sad_bi_html( $pillar['title_id'], $pillar['title_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h3>
					<p class="sad-pillar__text">
						<?php echo sad_bi_html( $pillar['text_id'], $pillar['text_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
