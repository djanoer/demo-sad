<?php
/**
 * Main Fallback Index Template
 *
 * Renders the 7-section one-page demo automatically even before a static front
 * page is assigned in WordPress Settings -> Reading.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'front-page' );
