<?php
/**
 * Theme Setup, Asset Enqueuing & Template Routing
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers core WordPress theme supports.
 *
 * @return void
 */
function sad_theme_setup() {
	load_theme_textdomain( SAD_TEXT_DOMAIN, get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'sad_theme_setup' );

/**
 * Enqueues typography, design tokens, main stylesheet, and theme JavaScript.
 *
 * @return void
 */
function sad_enqueue_assets() {
	$theme_uri = trailingslashit( get_template_directory_uri() );

	// Editorial serif (Cormorant Garamond) + crisp UI sans-serif (Plus Jakarta Sans).
	wp_enqueue_style(
		'sad-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sad-tokens',
		$theme_uri . 'assets/css/tokens.css',
		array(),
		SAD_THEME_VERSION
	);

	wp_enqueue_style(
		'sad-main',
		$theme_uri . 'assets/css/main.css',
		array( 'sad-tokens' ),
		SAD_THEME_VERSION
	);

	wp_enqueue_script(
		'sad-main',
		$theme_uri . 'assets/js/main.js',
		array(),
		SAD_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'sad-lightbox',
		$theme_uri . 'assets/js/lightbox.js',
		array( 'sad-main' ),
		SAD_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'sad-gallery-carousel',
		$theme_uri . 'assets/js/gallery-carousel.js',
		array( 'sad-main' ),
		SAD_THEME_VERSION,
		true
	);

	wp_localize_script(
		'sad-main',
		'SAD_CONFIG',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'action'       => SAD_CONTACT_ACTION,
			'nonce'        => wp_create_nonce( SAD_CONTACT_NONCE ),
			'defaultLang'       => SAD_DEFAULT_LANG,
			'defaultTheme'      => SAD_DEFAULT_THEME,
			'minAge'            => SAD_MIN_DRINKING_AGE,
			'galleryAutoplayMs' => SAD_GALLERY_AUTOPLAY_MS,
			'storageKeys'  => array(
				'lang'  => SAD_STORAGE_LANG,
				'theme' => SAD_STORAGE_THEME,
				'age'   => SAD_STORAGE_AGE,
			),
			'messages'     => array(
				'required' => sad_ui_pair( 'form_err_required' ),
				'sendFail' => sad_ui_pair( 'form_err_send' ),
				'sendOk'   => sad_ui_pair( 'form_ok_send' ),
				'sending'  => sad_ui_pair( 'form_sending' ),
				'submit'   => sad_ui_pair( 'form_submit' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sad_enqueue_assets' );

/**
 * Adds resource hints for Google Fonts to keep first paint fast (NFR-01).
 *
 * @param array<int, string|array<string, string>> $urls          URLs to print.
 * @param string                                   $relation_type Hint type.
 * @return array<int, string|array<string, string>>
 */
function sad_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'sad_resource_hints', 10, 2 );

/**
 * Outputs an inline early-boot script in <head> to restore saved theme and language
 * before CSS paints, preventing any flash of wrong theme/language.
 *
 * @return void
 */
function sad_print_early_boot_script() {
	?>
	<script>
	(function() {
		var root = document.documentElement;
		var params = new URLSearchParams(window.location.search);
		var urlLang = params.get('lang');
		var savedLang = null;
		var savedTheme = null;
		try {
			savedLang = window.localStorage.getItem('<?php echo esc_js( SAD_STORAGE_LANG ); ?>');
			savedTheme = window.localStorage.getItem('<?php echo esc_js( SAD_STORAGE_THEME ); ?>');
		} catch (e) {}

		var lang = (urlLang === 'id' || urlLang === 'en') ? urlLang : ((savedLang === 'id' || savedLang === 'en') ? savedLang : '<?php echo esc_js( SAD_DEFAULT_LANG ); ?>');
		var theme = (savedTheme === 'light' || savedTheme === 'dark') ? savedTheme : '<?php echo esc_js( SAD_DEFAULT_THEME ); ?>';

		root.setAttribute('data-lang', lang);
		root.setAttribute('lang', lang);
		root.setAttribute('data-theme', theme);
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'sad_print_early_boot_script', 1 );

/**
 * Registers custom query var for fallback demo product detail pages.
 *
 * @param string[] $vars Public query vars.
 * @return string[]
 */
function sad_register_query_vars( $vars ) {
	$vars[] = 'sad_demo_product';
	return $vars;
}
add_filter( 'query_vars', 'sad_register_query_vars' );

/**
 * Routes ?sad_demo_product=<slug> to single-sad_product.php when viewing fallback demo items.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function sad_route_demo_product_template( $template ) {
	$demo_slug = get_query_var( 'sad_demo_product' );
	if ( ! empty( $demo_slug ) ) {
		$product_template = locate_template( 'single-sad_product.php' );
		if ( ! empty( $product_template ) ) {
			return $product_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'sad_route_demo_product_template' );
