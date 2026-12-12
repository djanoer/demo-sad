<?php
/**
 * 404 Not Found Template
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="sad-section sad-404">
	<div class="sad-container sad-text-center">
		<div class="sad-prose-wrap sad-prose-wrap--center">
			<p class="sad-eyebrow">404</p>
			<h1 class="sad-section__title"><?php sad_e( 'not_found_title' ); ?></h1>
			<p class="sad-section__lead"><?php sad_e( 'not_found_body' ); ?></p>
			<div class="sad-404__actions">
				<a class="sad-btn sad-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php sad_e( 'back_to_home' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
