<?php
/**
 * Theme Header Template
 *
 * Renders document head, skip link, brand logo (assets/logo-sad2.png),
 * section navigation, language toggle (ID/EN), and theme toggle (Light/Dark).
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sad_nav_items  = sad_get_nav_items();
$sad_is_landing = ( is_front_page() || is_home() ) && ! get_query_var( 'sad_demo_product' );
$sad_base_url   = $sad_is_landing ? '' : trailingslashit( home_url( '/' ) );
$sad_logo_url   = sad_get_logo_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-lang="<?php echo esc_attr( SAD_DEFAULT_LANG ); ?>" data-theme="<?php echo esc_attr( SAD_DEFAULT_THEME ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'sad-body' ); ?>>
<?php wp_body_open(); ?>

<a class="sad-skip-link" href="#main-content">
	<?php sad_e( 'skip_to_content' ); ?>
</a>

<header class="sad-header" role="banner">
	<div class="sad-container sad-header__inner">
		<a class="sad-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img
				class="sad-brand__logo"
				src="<?php echo esc_url( $sad_logo_url ); ?>"
				alt="<?php echo esc_attr( SAD_COMPANY_NAME . ' Logo' ); ?>"
				width="44"
				height="60"
				decoding="async"
			/>
			<span class="sad-brand__text">
				<span class="sad-brand__name"><?php echo esc_html( SAD_COMPANY_NAME ); ?></span>
				<span class="sad-brand__sub">
					<?php echo sad_bi_html( 'Tabanan, Bali · DEMO', 'Tabanan, Bali · DEMO' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
			</span>
		</a>

		<nav id="sad-primary-nav" class="sad-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', SAD_TEXT_DOMAIN ); ?>">
			<ul class="sad-nav__list">
				<?php foreach ( $sad_nav_items as $nav_item ) : ?>
					<li class="sad-nav__item">
						<a
							class="sad-nav__link"
							href="<?php echo esc_url( $sad_base_url . '#' . $nav_item['id'] ); ?>"
							data-sad-nav-target="<?php echo esc_attr( $nav_item['id'] ); ?>"
						>
							<?php echo sad_bi_html( $nav_item['label_id'], $nav_item['label_en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="sad-header__controls">
			<div class="sad-lang-toggle" role="group" aria-label="Language switcher">
				<button
					type="button"
					class="sad-lang-toggle__btn"
					data-sad-set-lang="id"
					aria-pressed="true"
				>ID</button>
				<button
					type="button"
					class="sad-lang-toggle__btn"
					data-sad-set-lang="en"
					aria-pressed="false"
				>EN</button>
			</div>

			<button
				type="button"
				class="sad-theme-toggle"
				data-sad-theme-toggle
				aria-pressed="false"
				<?php
				$theme_aria = sad_ui_pair( 'theme_toggle_aria' );
				echo sad_bi_attr( 'aria-label', $theme_aria['id'], $theme_aria['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			>
				<span class="sad-theme-toggle__icon sad-theme-toggle__icon--moon" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
				</span>
				<span class="sad-theme-toggle__icon sad-theme-toggle__icon--sun" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
				</span>
				<span class="sad-theme-toggle__label sad-theme-toggle__label--dark">
					<?php sad_e( 'theme_to_dark' ); ?>
				</span>
				<span class="sad-theme-toggle__label sad-theme-toggle__label--light">
					<?php sad_e( 'theme_to_light' ); ?>
				</span>
			</button>

			<button
				type="button"
				class="sad-menu-toggle"
				data-sad-menu-toggle
				aria-expanded="false"
				aria-controls="sad-primary-nav"
				<?php
				$menu_aria = sad_ui_pair( 'nav_menu_open' );
				echo sad_bi_attr( 'aria-label', $menu_aria['id'], $menu_aria['en'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			>
				<span class="sad-menu-toggle__bar" aria-hidden="true"></span>
				<span class="sad-menu-toggle__bar" aria-hidden="true"></span>
				<span class="sad-menu-toggle__bar" aria-hidden="true"></span>
			</button>
		</div>
	</div>
</header>

<main id="main-content" class="sad-main" role="main">
