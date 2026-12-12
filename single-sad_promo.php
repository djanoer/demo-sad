<?php
/**
 * Single Promo / News Detail Template
 *
 * Renders an individual Promo / News post created in WordPress Admin.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( have_posts() ) :
	the_post();
	$post_id    = get_the_ID();
	$title_id   = get_the_title( $post_id );
	$title_en   = (string) get_post_meta( $post_id, '_sad_title_en', true );
	$title_en   = '' !== trim( $title_en ) ? $title_en : $title_id;
	$tag_id     = (string) get_post_meta( $post_id, '_sad_promo_tag_id', true );
	$tag_en     = (string) get_post_meta( $post_id, '_sad_promo_tag_en', true );
	$period_id  = (string) get_post_meta( $post_id, '_sad_promo_period_id', true );
	$period_en  = (string) get_post_meta( $post_id, '_sad_promo_period_en', true );
	$desc_id    = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	$desc_en    = (string) get_post_meta( $post_id, '_sad_description_en', true );
	$desc_en    = '' !== trim( $desc_en ) ? $desc_en : $desc_id;
	$meta_img   = (string) get_post_meta( $post_id, '_sad_demo_image', true );
	$image_url  = sad_resolve_post_image_url( $post_id, '' !== $meta_img ? $meta_img : 'demo-promo-01.svg' );
	?>
	<section class="sad-section sad-detail">
		<div class="sad-container">
			<nav class="sad-breadcrumb" aria-label="Breadcrumb">
				<a class="sad-back-link" href="<?php echo esc_url( trailingslashit( home_url( '/' ) ) . '#promo' ); ?>">
					&larr; <?php sad_e( 'back_to_home' ); ?>
				</a>
			</nav>

			<article class="sad-promo-article sad-prose-wrap">
				<div class="sad-promo-article__meta">
					<span class="sad-badge sad-badge--demo">
						<?php echo sad_bi_html( '' !== $tag_id ? $tag_id : 'CONTOH PROMO', '' !== $tag_en ? $tag_en : 'DEMO PROMO' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<span class="sad-promo-article__date">
						<?php echo sad_bi_html( '' !== $period_id ? $period_id : get_the_date( 'j F Y' ), '' !== $period_en ? $period_en : get_the_date( 'j F Y' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</div>

				<h1 class="sad-detail__title">
					<?php echo sad_bi_html( $title_id, $title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h1>

				<figure class="sad-promo-article__media">
					<img
						src="<?php echo esc_url( $image_url ); ?>"
						alt="<?php echo esc_attr( $title_id ); ?>"
						width="800"
						height="480"
						data-sad-lightbox
						data-title-id="<?php echo esc_attr( $title_id ); ?>"
						data-title-en="<?php echo esc_attr( $title_en ); ?>"
						data-caption-id="<?php echo esc_attr( $desc_id ); ?>"
						data-caption-en="<?php echo esc_attr( $desc_en ); ?>"
					/>
				</figure>

				<div class="sad-detail__body">
					<p><?php echo sad_bi_html( $desc_id, $desc_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				</div>

				<div class="sad-notice-box" role="note">
					<?php sad_e( 'product_notice_box' ); ?>
				</div>
			</article>
		</div>
	</section>
	<?php
endif;

get_footer();
