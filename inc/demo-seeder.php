<?php
/**
 * Demo Content Seeder & Admin Walkthrough Guide
 *
 * Automatically seeds the 7 demo products (3 AMDK + 4 SUADE), 6 gallery items,
 * and 2 promo/news entries upon theme activation so the staging site is
 * immediately editable from WordPress Admin without touching code.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seeds all structured demo content into WordPress Custom Post Types idempotently.
 *
 * @param bool $force Whether to re-seed even if the seeded option flag is set.
 * @return array{products: int, gallery: int, promos: int} Counts of created posts.
 */
function sad_seed_demo_content( $force = false ) {
	if ( ! $force && get_option( SAD_OPTION_SEEDED ) ) {
		return array(
			'products' => 0,
			'gallery'  => 0,
			'promos'   => 0,
		);
	}

	$demo   = sad_get_demo_content();
	$counts = array(
		'products' => 0,
		'gallery'  => 0,
		'promos'   => 0,
	);

	// 1. Seed 7 demo products.
	foreach ( $demo['products'] as $item ) {
		if ( sad_post_exists_by_slug( $item['slug'], SAD_CPT_PRODUCT ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => SAD_CPT_PRODUCT,
				'post_status'  => 'publish',
				'post_name'    => $item['slug'],
				'post_title'   => $item['title_id'],
				'post_excerpt' => $item['summary_id'],
				'post_content' => $item['description_id'],
				'menu_order'   => (int) $item['menu_order'],
			)
		);
		if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
			update_post_meta( $post_id, '_sad_product_line', $item['line'] );
			update_post_meta( $post_id, '_sad_demo_image', $item['demo_image'] );
			update_post_meta( $post_id, '_sad_title_en', $item['title_en'] );
			update_post_meta( $post_id, '_sad_product_variant_id', $item['variant_id'] );
			update_post_meta( $post_id, '_sad_product_variant_en', $item['variant_en'] );
			update_post_meta( $post_id, '_sad_summary_en', $item['summary_en'] );
			update_post_meta( $post_id, '_sad_description_en', $item['description_en'] );
			update_post_meta( $post_id, '_sad_notes_id', $item['notes_id'] );
			update_post_meta( $post_id, '_sad_notes_en', $item['notes_en'] );
			update_post_meta( $post_id, '_sad_serving_id', $item['serving_id'] );
			update_post_meta( $post_id, '_sad_serving_en', $item['serving_en'] );
			++$counts['products'];
		}
	}

	// 2. Seed 6 demo gallery items.
	foreach ( $demo['gallery'] as $item ) {
		if ( sad_post_exists_by_slug( $item['slug'], SAD_CPT_GALLERY ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'   => SAD_CPT_GALLERY,
				'post_status' => 'publish',
				'post_name'   => $item['slug'],
				'post_title'  => $item['title_id'],
				'menu_order'  => (int) $item['menu_order'],
			)
		);
		if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
			update_post_meta( $post_id, '_sad_demo_image', $item['demo_image'] );
			update_post_meta( $post_id, SAD_GALLERY_META_CATEGORY, sanitize_key( $item['category'] ) );
			update_post_meta( $post_id, '_sad_title_en', $item['title_en'] );
			update_post_meta( $post_id, '_sad_caption_id', $item['caption_id'] );
			update_post_meta( $post_id, '_sad_caption_en', $item['caption_en'] );
			++$counts['gallery'];
		}
	}

	// 3. Seed 2 demo promo/news entries.
	foreach ( $demo['promos'] as $item ) {
		if ( sad_post_exists_by_slug( $item['slug'], SAD_CPT_PROMO ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => SAD_CPT_PROMO,
				'post_status'  => 'publish',
				'post_name'    => $item['slug'],
				'post_title'   => $item['title_id'],
				'post_excerpt' => $item['summary_id'],
				'post_content' => $item['description_id'],
				'menu_order'   => (int) $item['menu_order'],
			)
		);
		if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
			update_post_meta( $post_id, '_sad_demo_image', $item['demo_image'] );
			update_post_meta( $post_id, '_sad_title_en', $item['title_en'] );
			update_post_meta( $post_id, '_sad_promo_tag_id', $item['tag_id'] );
			update_post_meta( $post_id, '_sad_promo_tag_en', $item['tag_en'] );
			update_post_meta( $post_id, '_sad_promo_period_id', $item['period_id'] );
			update_post_meta( $post_id, '_sad_promo_period_en', $item['period_en'] );
			update_post_meta( $post_id, '_sad_summary_en', $item['summary_en'] );
			update_post_meta( $post_id, '_sad_description_en', $item['description_en'] );
			++$counts['promos'];
		}
	}

	sad_backfill_demo_gallery_categories( true );
	update_option( SAD_OPTION_SEEDED, time() );
	flush_rewrite_rules();

	return $counts;
}

/**
 * Backfills _sad_gallery_category on already-seeded demo gallery posts once.
 *
 * @param bool $force Whether to run even if the backfill option is already set.
 * @return void
 */
function sad_backfill_demo_gallery_categories( $force = false ) {
	if ( ! $force && get_option( SAD_OPTION_GALLERY_CAT_BACKFILLED ) ) {
		return;
	}

	$demo = sad_get_demo_content();
	foreach ( $demo['gallery'] as $item ) {
		if ( empty( $item['slug'] ) || empty( $item['category'] ) ) {
			continue;
		}
		$existing = get_posts(
			array(
				'name'           => $item['slug'],
				'post_type'      => SAD_CPT_GALLERY,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! empty( $existing ) ) {
			$post_id = (int) $existing[0];
			$current = (string) get_post_meta( $post_id, SAD_GALLERY_META_CATEGORY, true );
			if ( '' === trim( $current ) ) {
				update_post_meta( $post_id, SAD_GALLERY_META_CATEGORY, sanitize_key( $item['category'] ) );
			}
		}
	}

	update_option( SAD_OPTION_GALLERY_CAT_BACKFILLED, time() );
}
add_action( 'init', 'sad_backfill_demo_gallery_categories', 20 );

/**
 * Checks whether a post with a specific slug already exists for a given post type.
 *
 * @param string $slug      Post slug.
 * @param string $post_type Post type name.
 * @return bool
 */
function sad_post_exists_by_slug( $slug, $post_type ) {
	$existing = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => $post_type,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return ! empty( $existing );
}

/**
 * Runs demo seeding and flushes rewrites when the theme is activated.
 *
 * @return void
 */
function sad_on_theme_activation() {
	sad_register_post_types();
	sad_seed_demo_content( false );
}
add_action( 'after_switch_theme', 'sad_on_theme_activation' );

/**
 * Registers the Appearance -> Demo Guide admin page for walkthroughs and re-seeding.
 *
 * @return void
 */
function sad_register_admin_guide_page() {
	add_theme_page(
		__( 'Sumber Air Dewa Demo Guide', SAD_TEXT_DOMAIN ),
		__( 'SAD Demo Guide', SAD_TEXT_DOMAIN ),
		'manage_options',
		'sad-demo-guide',
		'sad_render_admin_guide_page'
	);
}
add_action( 'admin_menu', 'sad_register_admin_guide_page' );

/**
 * Renders the Appearance -> SAD Demo Guide admin screen.
 *
 * @return void
 */
function sad_render_admin_guide_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$reseed_notice = '';
	if ( isset( $_POST['sad_reseed_action'] ) && check_admin_referer( 'sad_reseed_demo', 'sad_reseed_nonce' ) ) {
		$created       = sad_seed_demo_content( true );
		$reseed_notice = sprintf(
			/* translators: 1: products created, 2: gallery created, 3: promos created */
			__( 'Demo seed completed: %1$d product(s), %2$d gallery item(s), %3$d promo(s) added.', SAD_TEXT_DOMAIN ),
			$created['products'],
			$created['gallery'],
			$created['promos']
		);
	}

	$is_discouraging = ( '0' === (string) get_option( 'blog_public' ) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sumber Air Dewa — Demo Theme Guide', SAD_TEXT_DOMAIN ); ?></h1>

		<?php if ( '' !== $reseed_notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $reseed_notice ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $is_discouraging ) : ?>
			<div class="notice notice-warning">
				<p>
					<strong><?php esc_html_e( 'Staging SEO Reminder (FR-15):', SAD_TEXT_DOMAIN ); ?></strong>
					<?php esc_html_e( 'Search engine indexing is currently ENABLED. Please go to Settings → Reading and enable "Discourage search engines from indexing this site" so staging stays noindex.', SAD_TEXT_DOMAIN ); ?>
				</p>
			</div>
		<?php else : ?>
			<div class="notice notice-info">
				<p><?php esc_html_e( 'Staging SEO Check (FR-15): "Discourage search engines from indexing this site" is ENABLED.', SAD_TEXT_DOMAIN ); ?></p>
			</div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Client Admin Walkthrough (3 Actions Without Code)', SAD_TEXT_DOMAIN ); ?></h2>
		<ol>
			<li><strong><?php esc_html_e( 'Add a Product:', SAD_TEXT_DOMAIN ); ?></strong> <?php esc_html_e( 'Open Products (Demo) → Add Product, pick AMDK or SUADE (21+), set Featured Image, and Publish.', SAD_TEXT_DOMAIN ); ?></li>
			<li><strong><?php esc_html_e( 'Add a Gallery Image:', SAD_TEXT_DOMAIN ); ?></strong> <?php esc_html_e( 'Open Gallery (Demo) → Add Image, upload Featured Image, fill Indonesian/English captions, and Publish.', SAD_TEXT_DOMAIN ); ?></li>
			<li><strong><?php esc_html_e( 'Add a Promo / News Entry:', SAD_TEXT_DOMAIN ); ?></strong> <?php esc_html_e( 'Open Promo & News → Add Promo / News, write title & summary, set Featured Image, and Publish.', SAD_TEXT_DOMAIN ); ?></li>
		</ol>

		<h2><?php esc_html_e( 'Restore Missing Demo Content', SAD_TEXT_DOMAIN ); ?></h2>
		<p><?php esc_html_e( 'If any initial demo products, gallery items, or promos were deleted during testing, click below to restore missing sample entries without overwriting existing posts.', SAD_TEXT_DOMAIN ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'sad_reseed_demo', 'sad_reseed_nonce' ); ?>
			<input type="hidden" name="sad_reseed_action" value="1" />
			<?php submit_button( __( 'Seed Missing Demo Content', SAD_TEXT_DOMAIN ), 'primary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}
