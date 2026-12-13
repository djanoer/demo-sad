<?php
/**
 * Theme Configuration & Named Constants
 *
 * Centralizes all settings, verified brand facts, extracted logo tokens,
 * custom post type slugs, and storage keys so no magic values are hardcoded
 * across templates or scripts.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAD_THEME_VERSION', '1.0.3' );
define( 'SAD_TEXT_DOMAIN', 'sumber-air-dewa' );

// Appearance & compliance defaults (language handled by TranslatePress).
define( 'SAD_DEFAULT_THEME', 'light' );
define( 'SAD_MIN_DRINKING_AGE', 21 );
define( 'SAD_GALLERY_AUTOPLAY_MS', 5000 );
define( 'SAD_GALLERY_MAX_ITEMS', 30 );
define( 'SAD_GALLERY_DOTS_MAX', 8 );
define( 'SAD_GALLERY_DEFAULT_WIDTH', 800 );
define( 'SAD_GALLERY_DEFAULT_HEIGHT', 600 );
define( 'SAD_GALLERY_META_CATEGORY', '_sad_gallery_category' );

// Client-side storage keys.
define( 'SAD_STORAGE_THEME', 'sad_demo_theme' );
define( 'SAD_STORAGE_AGE', 'sad_demo_age_verified' );

// Custom Post Type slugs.
define( 'SAD_CPT_PRODUCT', 'sad_product' );
define( 'SAD_CPT_GALLERY', 'sad_gallery' );
define( 'SAD_CPT_PROMO', 'sad_promo' );

// Product line identifiers.
define( 'SAD_LINE_AMDK', 'amdk' );
define( 'SAD_LINE_SUADE', 'suade' );

// Demo seed state option keys.
define( 'SAD_OPTION_SEEDED', 'sad_demo_content_seeded_v1' );
define( 'SAD_OPTION_GALLERY_CAT_BACKFILLED', 'sad_gallery_category_backfilled_v1' );
define( 'SAD_OPTION_CONTACT_EMAIL', 'sad_demo_contact_email' );

// Brand assets (real verified logo file).
define( 'SAD_LOGO_REL_PATH', 'assets/logo-sad2.png' );
define( 'SAD_LOGO_WIDTH', 1188 );
define( 'SAD_LOGO_HEIGHT', 1632 );
define( 'SAD_HERO_LOGO_WIDTH', 360 );
define( 'SAD_HERO_LOGO_HEIGHT', 495 );

// Verified company facts (PRD Section 1.3 & FR-09 / FR-10 / FR-17).
define( 'SAD_COMPANY_NAME', 'PT Sumber Air Dewa' );
define( 'SAD_BRAND_ALCOHOL', 'SUADE' );
define( 'SAD_BRAND_WATER', 'AMDK' );
define( 'SAD_ESTABLISHED_YEAR', 2022 );
define( 'SAD_VERIFIED_ADDRESS', 'Jl. Pajajaran, Gang Air Dewa No. 89, Banjar Dinas Bantas Bale Agung, Desa Bantas, Selemadeg Timur, Tabanan, Bali' );
define( 'SAD_LINKEDIN_URL', 'https://id.linkedin.com/company/sumberairdewa' );
define( 'SAD_LINKEDIN_DISPLAY', 'id.linkedin.com/company/sumberairdewa' );

// Verified factory coordinates (FR-17, TC-18).
define( 'SAD_MAP_LAT', -8.510322 );
define( 'SAD_MAP_LNG', 115.07106 );
define( 'SAD_MAP_BBOX_DELTA', 0.008 );

// Verified credibility figures (FR-09, TC-10).
define( 'SAD_NPPBKC_DATE_ID', '29 Oktober 2026' );
define( 'SAD_NPPBKC_DATE_EN', '29 October 2026' );
define( 'SAD_UNTAPPD_BEER_COUNT', 15 );
define( 'SAD_WINERY_RATING', '5.0' );
define( 'SAD_WINERY_REVIEW_COUNT', 6 );

// Contact form AJAX action & nonce key.
define( 'SAD_CONTACT_ACTION', 'sad_submit_contact' );
define( 'SAD_CONTACT_NONCE', 'sad_contact_nonce' );

/**
 * Returns the exact palette tokens extracted from assets/logo-sad2.png
 * alongside WCAG AA (>= 4.5:1) accessible ink/surface derivations.
 *
 * @return array<string, string>
 */
function sad_get_design_tokens() {
	return array(
		'logo_cream'      => '#FEFBF3',
		'logo_sand'       => '#F3EAD5',
		'logo_gold'       => '#CAAD62',
		'logo_navy'       => '#365168',
		'ink_navy_deep'   => '#1D3042',
		'ink_gold_light'  => '#7A6326',
		'dark_bg'         => '#1B2B3A',
		'dark_surface'    => '#23374A',
		'dark_gold_hover' => '#DFC580',
	);
}

/**
 * Returns the single source of truth for gallery theme batches.
 *
 * @return array<string, array{label_id: string, label_en: string, line_id: string, line_en: string}>
 */
function sad_get_gallery_themes() {
	return array(
		'heritage' => array(
			'label_id' => 'Warisan & Kegiatan',
			'label_en' => 'Heritage & Activities',
			'line_id'  => 'Suasana Tabanan dan jejak kegiatan merek.',
			'line_en'  => "The Tabanan setting and the brand's activity footprint.",
		),
		'amdk'     => array(
			'label_id' => 'Lini AMDK',
			'label_en' => 'AMDK Line',
			'line_id'  => 'Lini pengemasan dan kontrol kualitas air.',
			'line_en'  => 'Bottling line and water quality control.',
		),
		'suade'    => array(
			'label_id' => 'Craft SUADE',
			'label_en' => 'SUADE Craft',
			'line_id'  => 'Fasilitas microbrewery & winery SUADE.',
			'line_en'  => 'The SUADE microbrewery & winery facility.',
		),
		'facility' => array(
			'label_id' => 'Fasilitas & Bahan Baku',
			'label_en' => 'Facility & Ingredients',
			'line_id'  => 'Bahan baku pilihan asal Eropa.',
			'line_en'  => 'Selected raw materials from Europe.',
		),
	);
}

/**
 * Resolves metadata for a gallery theme slug, falling back to a humanized
 * slug for unknown future categories without inventing translations.
 *
 * @param string $slug Gallery category slug.
 * @return array{slug: string, label_id: string, label_en: string, line_id: string, line_en: string}
 */
function sad_resolve_gallery_theme_meta( $slug ) {
	$clean  = sanitize_key( (string) $slug );
	$themes = sad_get_gallery_themes();

	if ( '' !== $clean && isset( $themes[ $clean ] ) ) {
		return array_merge( array( 'slug' => $clean ), $themes[ $clean ] );
	}

	if ( '' === $clean ) {
		$keys  = array_keys( $themes );
		$first = $keys[0];
		return array_merge( array( 'slug' => $first ), $themes[ $first ] );
	}

	$human = ucwords( str_replace( array( '-', '_' ), ' ', $clean ) );
	return array(
		'slug'     => $clean,
		'label_id' => $human,
		'label_en' => $human,
		'line_id'  => '',
		'line_en'  => '',
	);
}

/**
 * Returns supported theme modes.
 *
 * @return string[]
 */
function sad_get_supported_themes() {
	return array( 'light', 'dark' );
}

/**
 * Returns navigation anchors in exact section order (FR-01, TC-01).
 *
 * @return array<int, array<string, string>>
 */
function sad_get_nav_items() {
	return array(
		array(
			'id'       => 'story',
			'label_id' => 'Tentang',
			'label_en' => 'About',
		),
		array(
			'id'       => 'profile',
			'label_id' => 'Profil',
			'label_en' => 'Profile',
		),
		array(
			'id'       => 'products',
			'label_id' => 'Produk',
			'label_en' => 'Products',
		),
		array(
			'id'       => 'gallery',
			'label_id' => 'Galeri',
			'label_en' => 'Gallery',
		),
		array(
			'id'       => 'promo',
			'label_id' => 'Berita',
			'label_en' => 'News',
		),
		array(
			'id'       => 'credibility',
			'label_id' => 'Kredibilitas',
			'label_en' => 'Credibility',
		),
		array(
			'id'       => 'contact',
			'label_id' => 'Kontak',
			'label_en' => 'Contact',
		),
	);
}

/**
 * Builds the OpenStreetMap embed URL from verified coordinate constants.
 *
 * @return string
 */
function sad_get_map_embed_url() {
	$lat   = SAD_MAP_LAT;
	$lng   = SAD_MAP_LNG;
	$delta = SAD_MAP_BBOX_DELTA;

	$bbox = sprintf(
		'%.6f,%.6f,%.6f,%.6f',
		$lng - $delta,
		$lat - $delta,
		$lng + $delta,
		$lat + $delta
	);

	return sprintf(
		'https://www.openstreetmap.org/export/embed.html?bbox=%s&layer=mapnik&marker=%.6f,%.6f',
		rawurlencode( $bbox ),
		$lat,
		$lng
	);
}

/**
 * Builds the external map link from verified coordinate constants.
 *
 * @return string
 */
function sad_get_map_external_url() {
	return sprintf(
		'https://www.openstreetmap.org/?mlat=%.6f&mlon=%.6f#map=16/%.6f/%.6f',
		SAD_MAP_LAT,
		SAD_MAP_LNG,
		SAD_MAP_LAT,
		SAD_MAP_LNG
	);
}
