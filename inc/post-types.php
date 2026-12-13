<?php
/**
 * Custom Post Types & Admin Meta Boxes
 *
 * Registers admin-editable Products (AMDK & SUADE), Gallery, and Promo/News
 * so non-technical clients can add and update entries via WordPress Admin
 * without touching code (FR-07, FR-08, FR-12, FR-16, TC-08, TC-09, TC-13).
 *
 * Strictly omits any price or e-commerce fields (FR-04, FR-18).
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers custom post types for Products, Gallery, and Promo/News.
 *
 * @return void
 */
function sad_register_post_types() {
	// 1. Products (AMDK & SUADE).
	register_post_type(
		SAD_CPT_PRODUCT,
		array(
			'labels'             => array(
				'name'               => __( 'Products (Demo)', SAD_TEXT_DOMAIN ),
				'singular_name'      => __( 'Product (Demo)', SAD_TEXT_DOMAIN ),
				'add_new'            => __( 'Add Product', SAD_TEXT_DOMAIN ),
				'add_new_item'       => __( 'Add New Demo Product', SAD_TEXT_DOMAIN ),
				'edit_item'          => __( 'Edit Demo Product', SAD_TEXT_DOMAIN ),
				'new_item'           => __( 'New Demo Product', SAD_TEXT_DOMAIN ),
				'view_item'          => __( 'View Demo Product', SAD_TEXT_DOMAIN ),
				'search_items'       => __( 'Search Products', SAD_TEXT_DOMAIN ),
				'not_found'          => __( 'No products found.', SAD_TEXT_DOMAIN ),
				'menu_name'          => __( 'Products (Demo)', SAD_TEXT_DOMAIN ),
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-products',
			'has_archive'        => false,
			'rewrite'            => array(
				'slug'       => 'product',
				'with_front' => false,
			),
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	// 2. Gallery items.
	register_post_type(
		SAD_CPT_GALLERY,
		array(
			'labels'             => array(
				'name'               => __( 'Gallery (Demo)', SAD_TEXT_DOMAIN ),
				'singular_name'      => __( 'Gallery Image', SAD_TEXT_DOMAIN ),
				'add_new'            => __( 'Add Image', SAD_TEXT_DOMAIN ),
				'add_new_item'       => __( 'Add New Gallery Image', SAD_TEXT_DOMAIN ),
				'edit_item'          => __( 'Edit Gallery Image', SAD_TEXT_DOMAIN ),
				'new_item'           => __( 'New Gallery Image', SAD_TEXT_DOMAIN ),
				'search_items'       => __( 'Search Gallery', SAD_TEXT_DOMAIN ),
				'not_found'          => __( 'No gallery images found.', SAD_TEXT_DOMAIN ),
				'menu_name'          => __( 'Gallery (Demo)', SAD_TEXT_DOMAIN ),
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 21,
			'menu_icon'          => 'dashicons-format-gallery',
			'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	// 3. Promo & News entries.
	register_post_type(
		SAD_CPT_PROMO,
		array(
			'labels'             => array(
				'name'               => __( 'Promo & News (Demo)', SAD_TEXT_DOMAIN ),
				'singular_name'      => __( 'Promo / News', SAD_TEXT_DOMAIN ),
				'add_new'            => __( 'Add Promo / News', SAD_TEXT_DOMAIN ),
				'add_new_item'       => __( 'Add New Promo or News', SAD_TEXT_DOMAIN ),
				'edit_item'          => __( 'Edit Promo / News', SAD_TEXT_DOMAIN ),
				'new_item'           => __( 'New Promo / News', SAD_TEXT_DOMAIN ),
				'view_item'          => __( 'View Promo / News', SAD_TEXT_DOMAIN ),
				'search_items'       => __( 'Search Promo & News', SAD_TEXT_DOMAIN ),
				'not_found'          => __( 'No promo or news entries found.', SAD_TEXT_DOMAIN ),
				'menu_name'          => __( 'Promo & News', SAD_TEXT_DOMAIN ),
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'menu_position'      => 22,
			'menu_icon'          => 'dashicons-megaphone',
			'has_archive'        => false,
			'rewrite'            => array(
				'slug'       => 'news',
				'with_front' => false,
			),
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sad_register_post_types' );

/**
 * Registers meta boxes for bilingual fields and product line selection.
 *
 * @return void
 */
function sad_add_meta_boxes() {
	add_meta_box(
		'sad_product_details',
		__( 'Demo Product Settings & Bilingual Fields (No Prices)', SAD_TEXT_DOMAIN ),
		'sad_render_product_meta_box',
		SAD_CPT_PRODUCT,
		'normal',
		'high'
	);

	add_meta_box(
		'sad_gallery_details',
		__( 'Gallery Caption (ID & EN)', SAD_TEXT_DOMAIN ),
		'sad_render_gallery_meta_box',
		SAD_CPT_GALLERY,
		'normal',
		'high'
	);

	add_meta_box(
		'sad_promo_details',
		__( 'Promo / News Details & Bilingual Fields', SAD_TEXT_DOMAIN ),
		'sad_render_promo_meta_box',
		SAD_CPT_PROMO,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sad_add_meta_boxes' );

/**
 * Renders the Product meta box.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function sad_render_product_meta_box( $post ) {
	wp_nonce_field( 'sad_save_meta', 'sad_meta_nonce' );

	$line       = (string) get_post_meta( $post->ID, '_sad_product_line', true );
	$line       = in_array( $line, array( SAD_LINE_AMDK, SAD_LINE_SUADE ), true ) ? $line : SAD_LINE_AMDK;
	$title_en   = (string) get_post_meta( $post->ID, '_sad_title_en', true );
	$variant_id = (string) get_post_meta( $post->ID, '_sad_product_variant_id', true );
	$variant_en = (string) get_post_meta( $post->ID, '_sad_product_variant_en', true );
	$summary_en = (string) get_post_meta( $post->ID, '_sad_summary_en', true );
	$desc_en    = (string) get_post_meta( $post->ID, '_sad_description_en', true );
	$notes_id   = (string) get_post_meta( $post->ID, '_sad_notes_id', true );
	$notes_en   = (string) get_post_meta( $post->ID, '_sad_notes_en', true );
	$serving_id = (string) get_post_meta( $post->ID, '_sad_serving_id', true );
	$serving_en = (string) get_post_meta( $post->ID, '_sad_serving_en', true );
	?>
	<p class="description">
		<strong><?php esc_html_e( 'Demo Policy:', SAD_TEXT_DOMAIN ); ?></strong>
		<?php esc_html_e( 'Every product automatically displays a visible DEMO / CONTOH badge and never shows a price. Set a Featured Image on the right panel to display your own photo.', SAD_TEXT_DOMAIN ); ?>
	</p>
	<table class="form-table">
		<tr>
			<th><label for="sad_product_line"><?php esc_html_e( 'Product Line', SAD_TEXT_DOMAIN ); ?></label></th>
			<td>
				<select id="sad_product_line" name="sad_product_line">
					<option value="<?php echo esc_attr( SAD_LINE_AMDK ); ?>" <?php selected( $line, SAD_LINE_AMDK ); ?>>
						<?php esc_html_e( 'AMDK — Bottled Mineral Water (All Ages)', SAD_TEXT_DOMAIN ); ?>
					</option>
					<option value="<?php echo esc_attr( SAD_LINE_SUADE ); ?>" <?php selected( $line, SAD_LINE_SUADE ); ?>>
						<?php esc_html_e( 'SUADE — Wine, Beer & Spirits (21+ Age Gated)', SAD_TEXT_DOMAIN ); ?>
					</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="sad_title_en"><?php esc_html_e( 'English Title (Optional)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td>
				<input type="text" id="sad_title_en" name="sad_title_en" class="regular-text" value="<?php echo esc_attr( $title_en ); ?>" />
				<p class="description"><?php esc_html_e( 'Leave blank to reuse the main Indonesian title in English mode.', SAD_TEXT_DOMAIN ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="sad_product_variant_id"><?php esc_html_e( 'Variant / Style Label (ID)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_product_variant_id" name="sad_product_variant_id" class="regular-text" value="<?php echo esc_attr( $variant_id ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_product_variant_en"><?php esc_html_e( 'Variant / Style Label (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_product_variant_en" name="sad_product_variant_en" class="regular-text" value="<?php echo esc_attr( $variant_en ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_summary_en"><?php esc_html_e( 'Short Summary (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sad_summary_en" name="sad_summary_en" rows="2" class="large-text"><?php echo esc_textarea( $summary_en ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sad_description_en"><?php esc_html_e( 'Full Description (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sad_description_en" name="sad_description_en" rows="4" class="large-text"><?php echo esc_textarea( $desc_en ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sad_notes_id"><?php esc_html_e( 'Product Notes (ID)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_notes_id" name="sad_notes_id" class="large-text" value="<?php echo esc_attr( $notes_id ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_notes_en"><?php esc_html_e( 'Product Notes (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_notes_en" name="sad_notes_en" class="large-text" value="<?php echo esc_attr( $notes_en ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_serving_id"><?php esc_html_e( 'Serving / Status Note (ID)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_serving_id" name="sad_serving_id" class="large-text" value="<?php echo esc_attr( $serving_id ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_serving_en"><?php esc_html_e( 'Serving / Status Note (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_serving_en" name="sad_serving_en" class="large-text" value="<?php echo esc_attr( $serving_en ); ?>" /></td>
		</tr>
	</table>
	<?php
}

/**
 * Renders the Gallery meta box.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function sad_render_gallery_meta_box( $post ) {
	wp_nonce_field( 'sad_save_meta', 'sad_meta_nonce' );

	$themes     = sad_get_gallery_themes();
	$category   = sanitize_key( (string) get_post_meta( $post->ID, SAD_GALLERY_META_CATEGORY, true ) );
	$theme_keys = array_keys( $themes );
	if ( '' === $category && ! empty( $theme_keys ) ) {
		$category = $theme_keys[0];
	}
	$title_en   = (string) get_post_meta( $post->ID, '_sad_title_en', true );
	$caption_id = (string) get_post_meta( $post->ID, '_sad_caption_id', true );
	$caption_en = (string) get_post_meta( $post->ID, '_sad_caption_en', true );
	?>
	<p class="description">
		<?php esc_html_e( 'Upload your image in the Featured Image panel on the right, pick its gallery theme, and enter Indonesian and English captions below. It will appear immediately inside its theme batch.', SAD_TEXT_DOMAIN ); ?>
	</p>
	<table class="form-table">
		<tr>
			<th><label for="sad_gallery_category"><?php esc_html_e( 'Gallery Theme', SAD_TEXT_DOMAIN ); ?></label></th>
			<td>
				<select id="sad_gallery_category" name="sad_gallery_category">
					<?php foreach ( $themes as $slug => $meta ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $category, $slug ); ?>>
							<?php echo esc_html( $meta['label_id'] . ' / ' . $meta['label_en'] ); ?>
						</option>
					<?php endforeach; ?>
					<?php if ( '' !== $category && ! isset( $themes[ $category ] ) ) : ?>
						<?php $fallback_meta = sad_resolve_gallery_theme_meta( $category ); ?>
						<option value="<?php echo esc_attr( $category ); ?>" selected="selected">
							<?php echo esc_html( $fallback_meta['label_en'] ); ?>
						</option>
					<?php endif; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="sad_title_en"><?php esc_html_e( 'English Title (Optional)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_title_en" name="sad_title_en" class="regular-text" value="<?php echo esc_attr( $title_en ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_caption_id"><?php esc_html_e( 'Caption (Indonesian)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sad_caption_id" name="sad_caption_id" rows="2" class="large-text"><?php echo esc_textarea( $caption_id ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sad_caption_en"><?php esc_html_e( 'Caption (English)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sad_caption_en" name="sad_caption_en" rows="2" class="large-text"><?php echo esc_textarea( $caption_en ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

/**
 * Renders the Promo / News meta box.
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function sad_render_promo_meta_box( $post ) {
	wp_nonce_field( 'sad_save_meta', 'sad_meta_nonce' );

	$title_en   = (string) get_post_meta( $post->ID, '_sad_title_en', true );
	$tag_id     = (string) get_post_meta( $post->ID, '_sad_promo_tag_id', true );
	$tag_en     = (string) get_post_meta( $post->ID, '_sad_promo_tag_en', true );
	$period_id  = (string) get_post_meta( $post->ID, '_sad_promo_period_id', true );
	$period_en  = (string) get_post_meta( $post->ID, '_sad_promo_period_en', true );
	$summary_en = (string) get_post_meta( $post->ID, '_sad_summary_en', true );
	$desc_en    = (string) get_post_meta( $post->ID, '_sad_description_en', true );
	?>
	<p class="description">
		<?php esc_html_e( 'Use the main title & editor for Indonesian text, and optional English fields below. Never enter fabricated prices.', SAD_TEXT_DOMAIN ); ?>
	</p>
	<table class="form-table">
		<tr>
			<th><label for="sad_title_en"><?php esc_html_e( 'English Title (Optional)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_title_en" name="sad_title_en" class="regular-text" value="<?php echo esc_attr( $title_en ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_promo_tag_id"><?php esc_html_e( 'Badge Label (ID)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_promo_tag_id" name="sad_promo_tag_id" class="regular-text" placeholder="CONTOH PROMO" value="<?php echo esc_attr( $tag_id ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_promo_tag_en"><?php esc_html_e( 'Badge Label (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_promo_tag_en" name="sad_promo_tag_en" class="regular-text" placeholder="DEMO PROMO" value="<?php echo esc_attr( $tag_en ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_promo_period_id"><?php esc_html_e( 'Date / Period Label (ID)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_promo_period_id" name="sad_promo_period_id" class="regular-text" value="<?php echo esc_attr( $period_id ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_promo_period_en"><?php esc_html_e( 'Date / Period Label (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><input type="text" id="sad_promo_period_en" name="sad_promo_period_en" class="regular-text" value="<?php echo esc_attr( $period_en ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="sad_summary_en"><?php esc_html_e( 'Short Summary (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sad_summary_en" name="sad_summary_en" rows="2" class="large-text"><?php echo esc_textarea( $summary_en ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="sad_description_en"><?php esc_html_e( 'Full Article (EN)', SAD_TEXT_DOMAIN ); ?></label></th>
			<td><textarea id="sad_description_en" name="sad_description_en" rows="4" class="large-text"><?php echo esc_textarea( $desc_en ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

/**
 * Saves custom meta box fields securely.
 *
 * @param int $post_id Saved post ID.
 * @return void
 */
function sad_save_custom_meta( $post_id ) {
	if ( ! isset( $_POST['sad_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sad_meta_nonce'] ) ), 'sad_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sad_product_line'] ) ) {
		$line = sanitize_key( wp_unslash( $_POST['sad_product_line'] ) );
		if ( in_array( $line, array( SAD_LINE_AMDK, SAD_LINE_SUADE ), true ) ) {
			update_post_meta( $post_id, '_sad_product_line', $line );
		}
	}

	if ( isset( $_POST['sad_gallery_category'] ) ) {
		$gallery_cat = sanitize_key( wp_unslash( $_POST['sad_gallery_category'] ) );
		if ( '' !== $gallery_cat ) {
			update_post_meta( $post_id, SAD_GALLERY_META_CATEGORY, $gallery_cat );
		}
	}

	$text_fields = array(
		'sad_title_en'           => '_sad_title_en',
		'sad_product_variant_id' => '_sad_product_variant_id',
		'sad_product_variant_en' => '_sad_product_variant_en',
		'sad_notes_id'           => '_sad_notes_id',
		'sad_notes_en'           => '_sad_notes_en',
		'sad_serving_id'         => '_sad_serving_id',
		'sad_serving_en'         => '_sad_serving_en',
		'sad_promo_tag_id'       => '_sad_promo_tag_id',
		'sad_promo_tag_en'       => '_sad_promo_tag_en',
		'sad_promo_period_id'    => '_sad_promo_period_id',
		'sad_promo_period_en'    => '_sad_promo_period_en',
	);

	foreach ( $text_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}

	$textarea_fields = array(
		'sad_summary_en'     => '_sad_summary_en',
		'sad_description_en' => '_sad_description_en',
		'sad_caption_id'     => '_sad_caption_id',
		'sad_caption_en'     => '_sad_caption_en',
	);

	foreach ( $textarea_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}
}
add_action( 'save_post', 'sad_save_custom_meta' );

/**
 * Adds a helpful "Line" column to the Products admin list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function sad_product_admin_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['sad_line'] = __( 'Product Line', SAD_TEXT_DOMAIN );
		}
	}
	return $new;
}
add_filter( 'manage_' . SAD_CPT_PRODUCT . '_posts_columns', 'sad_product_admin_columns' );

/**
 * Renders the Product Line column value in WP Admin.
 *
 * @param string $column  Column slug.
 * @param int    $post_id Post ID.
 * @return void
 */
function sad_product_admin_column_content( $column, $post_id ) {
	if ( 'sad_line' !== $column ) {
		return;
	}
	$line = (string) get_post_meta( $post_id, '_sad_product_line', true );
	if ( SAD_LINE_SUADE === $line ) {
		echo '<strong>SUADE (21+)</strong>';
	} else {
		echo '<span>AMDK (All Ages)</span>';
	}
}
add_action( 'manage_' . SAD_CPT_PRODUCT . '_posts_custom_column', 'sad_product_admin_column_content', 10, 2 );
