<?php
/**
 * Front Page Template — One-Page Demo Landing Page (7 Sections in Order)
 *
 * 1. Hero
 * 2. Brand Story
 * 3. Products (AMDK + 21+ Age-Gated SUADE)
 * 4. Gallery
 * 5. Promo / News
 * 6. Credibility (Verified Facts Only)
 * 7. Contact (Verified Address, Coordinates Map, LinkedIn, Placeholder Email/WA, Form)
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$sad_sections = array(
	'hero',
	'story',
	'profile',
	'products',
	'gallery',
	'promo',
	'credibility',
	'contact',
);

foreach ( $sad_sections as $sad_section ) {
	get_template_part( 'template-parts/section', $sad_section );
}

get_footer();
