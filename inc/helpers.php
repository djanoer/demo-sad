<?php
/**
 * Theme Helper Functions & Data Query Layer
 *
 * Queries WordPress Custom Post Types (Products, Gallery, Promo/News) and
 * gracefully falls back to structured demo content in content/demo-content.php
 * if a CPT has not been seeded yet.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the full URL of the verified company logo asset.
 *
 * @return string
 */
function sad_get_logo_url() {
	return trailingslashit( get_template_directory_uri() ) . SAD_LOGO_REL_PATH;
}

/**
 * Returns the URL for a bundled demo SVG artwork file.
 *
 * @param string $filename Filename inside assets/images/demo/.
 * @return string
 */
function sad_get_demo_image_url( $filename ) {
	$clean = sanitize_file_name( (string) $filename );
	if ( '' === $clean ) {
		return sad_get_logo_url();
	}
	return trailingslashit( get_template_directory_uri() ) . 'assets/images/demo/' . $clean;
}

/**
 * Resolves the image URL for a WordPress post (Featured Image first, then demo SVG fallback).
 *
 * @param int    $post_id       WordPress post ID.
 * @param string $fallback_file Demo image filename fallback.
 * @param string $size          WordPress image size.
 * @return string
 */
function sad_resolve_post_image_url( $post_id, $fallback_file = '', $size = 'large' ) {
	if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
		$thumb_url = get_the_post_thumbnail_url( $post_id, $size );
		if ( ! empty( $thumb_url ) ) {
			return $thumb_url;
		}
	}

	if ( $post_id > 0 && '' === $fallback_file ) {
		$fallback_file = (string) get_post_meta( $post_id, '_sad_demo_image', true );
	}

	if ( '' !== $fallback_file ) {
		return sad_get_demo_image_url( $fallback_file );
	}

	return sad_get_demo_image_url( 'demo-gallery-01.svg' );
}

/**
 * Resolves the real pixel dimensions for a post's Featured Image, falling back
 * to the named gallery dimension constants when no attachment dimensions exist.
 *
 * @param int    $post_id WordPress post ID.
 * @param string $size    WordPress image size.
 * @return array{width: int, height: int}
 */
function sad_resolve_post_image_dimensions( $post_id, $size = 'large' ) {
	if ( $post_id > 0 && has_post_thumbnail( $post_id ) ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), $size );
		if ( is_array( $src ) && ! empty( $src[1] ) && ! empty( $src[2] ) ) {
			return array(
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			);
		}
	}

	return array(
		'width'  => SAD_GALLERY_DEFAULT_WIDTH,
		'height' => SAD_GALLERY_DEFAULT_HEIGHT,
	);
}

/**
 * Retrieves products for a specific line ('amdk' or 'suade') from CPT,
 * falling back to content/demo-content.php if no published posts exist yet.
 *
 * @param string $line Product line constant (SAD_LINE_AMDK or SAD_LINE_SUADE).
 * @return array<int, array<string, mixed>>
 */
function sad_get_products_by_line( $line ) {
	$query = new WP_Query(
		array(
			'post_type'      => SAD_CPT_PRODUCT,
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'meta_query'     => array(
				array(
					'key'   => '_sad_product_line',
					'value' => $line,
				),
			),
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id = get_the_ID();
			$items[] = sad_format_product_post( $post_id );
		}
		wp_reset_postdata();
		return $items;
	}

	// Fallback to structured demo content if CPT is not seeded yet.
	$demo = sad_get_demo_content();
	foreach ( $demo['products'] as $product ) {
		if ( $product['line'] !== $line ) {
			continue;
		}
		$items[] = array(
			'id'             => 0,
			'slug'           => $product['slug'],
			'line'           => $product['line'],
			'permalink'      => add_query_arg( 'sad_demo_product', $product['slug'], home_url( '/' ) ),
			'image_url'      => sad_get_demo_image_url( $product['demo_image'] ),
			'title_id'       => $product['title_id'],
			'title_en'       => $product['title_en'],
			'variant_id'     => $product['variant_id'],
			'variant_en'     => $product['variant_en'],
			'summary_id'     => $product['summary_id'],
			'summary_en'     => $product['summary_en'],
			'description_id' => $product['description_id'],
			'description_en' => $product['description_en'],
			'notes_id'       => $product['notes_id'],
			'notes_en'       => $product['notes_en'],
			'serving_id'     => $product['serving_id'],
			'serving_en'     => $product['serving_en'],
		);
	}

	return $items;
}

/**
 * Formats a WordPress sad_product post into a normalized bilingual array.
 *
 * @param int $post_id WordPress post ID.
 * @return array<string, mixed>
 */
function sad_format_product_post( $post_id ) {
	$title_id = (string) get_post_field( 'post_title', $post_id );
	$title_en = (string) get_post_meta( $post_id, '_sad_title_en', true );
	if ( '' === trim( $title_en ) ) {
		$title_en = $title_id;
	}

	$excerpt = (string) get_post_field( 'post_excerpt', $post_id );
	$content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	if ( '' === trim( $excerpt ) ) {
		$excerpt = wp_trim_words( $content, 24, '...' );
	}

	$summary_en = (string) get_post_meta( $post_id, '_sad_summary_en', true );
	if ( '' === trim( $summary_en ) ) {
		$summary_en = $excerpt;
	}

	$desc_en = (string) get_post_meta( $post_id, '_sad_description_en', true );
	if ( '' === trim( $desc_en ) ) {
		$desc_en = '' !== trim( $content ) ? $content : $summary_en;
	}

	$line = (string) get_post_meta( $post_id, '_sad_product_line', true );
	if ( ! in_array( $line, array( SAD_LINE_AMDK, SAD_LINE_SUADE ), true ) ) {
		$line = SAD_LINE_AMDK;
	}

	$variant_id = (string) get_post_meta( $post_id, '_sad_product_variant_id', true );
	$variant_en = (string) get_post_meta( $post_id, '_sad_product_variant_en', true );
	if ( '' === trim( $variant_id ) ) {
		$variant_id = SAD_LINE_SUADE === $line ? 'Lini Craft SUADE · DEMO' : 'Lini AMDK · DEMO';
	}
	if ( '' === trim( $variant_en ) ) {
		$variant_en = SAD_LINE_SUADE === $line ? 'SUADE Craft Line · DEMO' : 'AMDK Water Line · DEMO';
	}

	$notes_id = (string) get_post_meta( $post_id, '_sad_notes_id', true );
	$notes_en = (string) get_post_meta( $post_id, '_sad_notes_en', true );
	if ( '' === trim( $notes_id ) ) {
		$notes_id = 'Entri demo yang ditambahkan melalui admin WordPress. Tanpa harga.';
	}
	if ( '' === trim( $notes_en ) ) {
		$notes_en = '' !== trim( $notes_id ) ? $notes_id : 'Demo entry added via WordPress admin. No price displayed.';
	}

	$serving_id = (string) get_post_meta( $post_id, '_sad_serving_id', true );
	$serving_en = (string) get_post_meta( $post_id, '_sad_serving_en', true );
	if ( '' === trim( $serving_id ) ) {
		$serving_id = SAD_LINE_SUADE === $line
			? 'Khusus usia 21 tahun ke atas. Konsumsi secara bertanggung jawab.'
			: 'Cocok untuk segala usia. Spesifikasi resmi menunggu data perusahaan.';
	}
	if ( '' === trim( $serving_en ) ) {
		$serving_en = SAD_LINE_SUADE === $line
			? 'Strictly for visitors aged 21 and older. Please enjoy responsibly.'
			: 'Suitable for all ages. Official specifications pending client data.';
	}

	$fallback_img = SAD_LINE_SUADE === $line ? 'demo-suade-saison.svg' : 'demo-amdk-600ml.svg';
	$meta_img     = (string) get_post_meta( $post_id, '_sad_demo_image', true );
	if ( '' !== $meta_img ) {
		$fallback_img = $meta_img;
	}

	return array(
		'id'             => $post_id,
		'slug'           => get_post_field( 'post_name', $post_id ),
		'line'           => $line,
		'permalink'      => get_permalink( $post_id ),
		'image_url'      => sad_resolve_post_image_url( $post_id, $fallback_img ),
		'title_id'       => $title_id,
		'title_en'       => $title_en,
		'variant_id'     => $variant_id,
		'variant_en'     => $variant_en,
		'summary_id'     => $excerpt,
		'summary_en'     => $summary_en,
		'description_id' => '' !== trim( $content ) ? $content : $excerpt,
		'description_en' => $desc_en,
		'notes_id'       => $notes_id,
		'notes_en'       => $notes_en,
		'serving_id'     => $serving_id,
		'serving_en'     => $serving_en,
	);
}

/**
 * Finds a fallback demo product by slug (when accessed via ?sad_demo_product=slug).
 *
 * @param string $slug Product slug.
 * @return array<string, mixed>|null
 */
function sad_find_demo_product_by_slug( $slug ) {
	$demo = sad_get_demo_content();
	foreach ( $demo['products'] as $product ) {
		if ( $product['slug'] === $slug ) {
			return array(
				'id'             => 0,
				'slug'           => $product['slug'],
				'line'           => $product['line'],
				'permalink'      => add_query_arg( 'sad_demo_product', $product['slug'], home_url( '/' ) ),
				'image_url'      => sad_get_demo_image_url( $product['demo_image'] ),
				'title_id'       => $product['title_id'],
				'title_en'       => $product['title_en'],
				'variant_id'     => $product['variant_id'],
				'variant_en'     => $product['variant_en'],
				'summary_id'     => $product['summary_id'],
				'summary_en'     => $product['summary_en'],
				'description_id' => $product['description_id'],
				'description_en' => $product['description_en'],
				'notes_id'       => $product['notes_id'],
				'notes_en'       => $product['notes_en'],
				'serving_id'     => $product['serving_id'],
				'serving_en'     => $product['serving_en'],
			);
		}
	}
	return null;
}

/**
 * Retrieves all gallery items from CPT, falling back to demo content if empty.
 *
 * @return array<int, array<string, mixed>>
 */
function sad_get_gallery_items() {
	$query = new WP_Query(
		array(
			'post_type'      => SAD_CPT_GALLERY,
			'post_status'    => 'publish',
			'posts_per_page' => SAD_GALLERY_MAX_ITEMS,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);

	$demo          = sad_get_demo_content();
	$demo_cat_map  = array();
	foreach ( $demo['gallery'] as $demo_entry ) {
		if ( ! empty( $demo_entry['slug'] ) && ! empty( $demo_entry['category'] ) ) {
			$demo_cat_map[ $demo_entry['slug'] ] = sanitize_key( $demo_entry['category'] );
		}
	}

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id    = get_the_ID();
			$slug       = (string) get_post_field( 'post_name', $post_id );
			$title_id   = (string) get_post_field( 'post_title', $post_id );
			$title_en   = (string) get_post_meta( $post_id, '_sad_title_en', true );
			$caption_id = (string) get_post_meta( $post_id, '_sad_caption_id', true );
			$caption_en = (string) get_post_meta( $post_id, '_sad_caption_en', true );
			$meta_img   = (string) get_post_meta( $post_id, '_sad_demo_image', true );
			$category   = sanitize_key( (string) get_post_meta( $post_id, SAD_GALLERY_META_CATEGORY, true ) );
			$dims       = sad_resolve_post_image_dimensions( $post_id );

			if ( '' === $category && isset( $demo_cat_map[ $slug ] ) ) {
				$category = $demo_cat_map[ $slug ];
			}
			if ( '' === $category ) {
				$theme_keys = array_keys( sad_get_gallery_themes() );
				$category   = $theme_keys[0];
			}

			if ( '' === trim( $title_en ) ) {
				$title_en = $title_id;
			}
			if ( '' === trim( $caption_id ) ) {
				$caption_id = $title_id;
			}
			if ( '' === trim( $caption_en ) ) {
				$caption_en = $caption_id;
			}

			$items[] = array(
				'id'           => $post_id,
				'category'     => $category,
				'image_url'    => sad_resolve_post_image_url( $post_id, '' !== $meta_img ? $meta_img : 'demo-gallery-01.svg' ),
				'image_width'  => $dims['width'],
				'image_height' => $dims['height'],
				'title_id'     => $title_id,
				'title_en'     => $title_en,
				'caption_id'   => $caption_id,
				'caption_en'   => $caption_en,
			);
		}
		wp_reset_postdata();
		return $items;
	}

	foreach ( $demo['gallery'] as $entry ) {
		$items[] = array(
			'id'           => 0,
			'category'     => sanitize_key( (string) $entry['category'] ),
			'image_url'    => sad_get_demo_image_url( $entry['demo_image'] ),
			'image_width'  => SAD_GALLERY_DEFAULT_WIDTH,
			'image_height' => SAD_GALLERY_DEFAULT_HEIGHT,
			'title_id'     => $entry['title_id'],
			'title_en'     => $entry['title_en'],
			'caption_id'   => $entry['caption_id'],
			'caption_en'   => $entry['caption_en'],
		);
	}

	return $items;
}

/**
 * Groups gallery items into themed batches ordered by first item menu_order.
 *
 * @return array<int, array<string, mixed>>
 */
function sad_get_gallery_batches() {
	$items   = sad_get_gallery_items();
	$grouped = array();

	foreach ( $items as $item ) {
		$meta = sad_resolve_gallery_theme_meta( isset( $item['category'] ) ? $item['category'] : '' );
		$slug = $meta['slug'];
		if ( ! isset( $grouped[ $slug ] ) ) {
			$grouped[ $slug ] = array(
				'slug'     => $slug,
				'label_id' => $meta['label_id'],
				'label_en' => $meta['label_en'],
				'line_id'  => $meta['line_id'],
				'line_en'  => $meta['line_en'],
				'cover'    => $item,
				'items'    => array(),
			);
		}
		$grouped[ $slug ]['items'][] = $item;
	}

	$batches = array();
	foreach ( $grouped as $batch ) {
		$batch['count'] = count( $batch['items'] );
		$batches[]      = $batch;
	}

	return $batches;
}

/**
 * Retrieves all promo/news entries from CPT, falling back to demo content if empty.
 *
 * @return array<int, array<string, mixed>>
 */
function sad_get_promo_items() {
	$query = new WP_Query(
		array(
			'post_type'      => SAD_CPT_PROMO,
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id    = get_the_ID();
			$title_id   = (string) get_post_field( 'post_title', $post_id );
			$title_en   = (string) get_post_meta( $post_id, '_sad_title_en', true );
			$excerpt    = (string) get_post_field( 'post_excerpt', $post_id );
			$content    = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
			if ( '' === trim( $excerpt ) ) {
				$excerpt = wp_trim_words( $content, 28, '...' );
			}
			$summary_en = (string) get_post_meta( $post_id, '_sad_summary_en', true );
			$tag_id     = (string) get_post_meta( $post_id, '_sad_promo_tag_id', true );
			$tag_en     = (string) get_post_meta( $post_id, '_sad_promo_tag_en', true );
			$period_id  = (string) get_post_meta( $post_id, '_sad_promo_period_id', true );
			$period_en  = (string) get_post_meta( $post_id, '_sad_promo_period_en', true );
			$meta_img   = (string) get_post_meta( $post_id, '_sad_demo_image', true );

			$items[] = array(
				'id'         => $post_id,
				'permalink'  => get_permalink( $post_id ),
				'image_url'  => sad_resolve_post_image_url( $post_id, '' !== $meta_img ? $meta_img : 'demo-promo-01.svg' ),
				'tag_id'     => '' !== trim( $tag_id ) ? $tag_id : 'CONTOH PROMO',
				'tag_en'     => '' !== trim( $tag_en ) ? $tag_en : 'DEMO PROMO',
				'period_id'  => '' !== trim( $period_id ) ? $period_id : get_the_date( 'j F Y', $post_id ),
				'period_en'  => '' !== trim( $period_en ) ? $period_en : get_the_date( 'j F Y', $post_id ),
				'title_id'   => $title_id,
				'title_en'   => '' !== trim( $title_en ) ? $title_en : $title_id,
				'summary_id' => $excerpt,
				'summary_en' => '' !== trim( $summary_en ) ? $summary_en : $excerpt,
			);
		}
		wp_reset_postdata();
		return $items;
	}

	$demo = sad_get_demo_content();
	foreach ( $demo['promos'] as $entry ) {
		$items[] = array(
			'id'         => 0,
			'permalink'  => '#contact',
			'image_url'  => sad_get_demo_image_url( $entry['demo_image'] ),
			'tag_id'     => $entry['tag_id'],
			'tag_en'     => $entry['tag_en'],
			'period_id'  => $entry['period_id'],
			'period_en'  => $entry['period_en'],
			'title_id'   => $entry['title_id'],
			'title_en'   => $entry['title_en'],
			'summary_id' => $entry['summary_id'],
			'summary_en' => $entry['summary_en'],
		);
	}

	return $items;
}
