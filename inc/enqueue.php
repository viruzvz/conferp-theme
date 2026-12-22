<?php
/**
 * Enqueue scripts and styles.
 *
 * @package conferp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Enqueue theme assets.
 *
 * @return void
 */
function conferp_enqueue_assets() {

	$theme_version = wp_get_theme()->get( 'Version' );

	$cookie_consent_path = get_template_directory() . '/assets/js/cookie-consent.js';
	if ( file_exists( $cookie_consent_path ) ) {
		wp_enqueue_script( 'conferp-cookie-consent', get_template_directory_uri() . '/assets/js/cookie-consent.js', array(), filemtime( $cookie_consent_path ), true );
	}


	/** Google Tag Manager — consent-gated integration. */
	$google_path = get_template_directory() . '/assets/js/google-integrations.js';
	$google_config = conferp_google_integrations_config();
	if ( $google_config && file_exists( $google_path ) && wp_script_is( 'conferp-cookie-consent', 'enqueued' ) ) {
		wp_enqueue_script( 'conferp-google-integrations', get_template_directory_uri() . '/assets/js/google-integrations.js', array( 'conferp-cookie-consent' ), filemtime( $google_path ), true );
		wp_add_inline_script( 'conferp-google-integrations', 'window.conferpGoogleConfig = ' . wp_json_encode( $google_config ) . ';', 'before' );
	}


	/**
	 * Asset paths used for cache busting.
	 */
	$theme_css_path            = get_template_directory() . '/assets/css/theme.css';
	$theme_js_path             = get_template_directory() . '/assets/js/theme.js';
	$utility_bar_js_path       = get_template_directory() . '/assets/js/utility-bar.js';
	$accessibility_js_path     = get_template_directory() . '/assets/js/accessibility.js';
	$primary_navigation_js_path = get_template_directory() . '/assets/js/primary-navigation.js';
	$mobile_navigation_js_path = get_template_directory() . '/assets/js/mobile-navigation.js';
	$hero_carousel_js_path     = get_template_directory() . '/assets/js/hero-carousel.js';
	$load_more_js_path           = get_template_directory() . '/assets/js/load-more.js';
	$home_conrerps_js_path       = get_template_directory() . '/assets/js/home-conrerps.js';
	$home_links_js_path          = get_template_directory() . '/assets/js/home-links-institucionais.js';


	/**
	 * ======================================================
	 * Main Stylesheet
	 * ======================================================
	 *
	 * Bootstrap + CONFERP styles are compiled
	 * through Sass into theme.css.
	 */

	/**
	 * Montserrat — global institutional typography.
	 * Loaded on every public page, including those without Elementor.
	 */
	wp_enqueue_style(
		'conferp-montserrat',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'conferp',
		get_template_directory_uri() . '/assets/css/theme.css',
		array( 'conferp-montserrat' ),
		file_exists( $theme_css_path )
			? filemtime( $theme_css_path )
			: $theme_version
	);


	/**
	 * ======================================================
	 * Accessibility
	 * ======================================================
	 */

	wp_enqueue_script(
		'conferp-accessibility',
		get_template_directory_uri() . '/assets/js/accessibility.js',
		array(),
		file_exists( $accessibility_js_path )
			? filemtime( $accessibility_js_path )
			: $theme_version,
		true
	);


	/**
	 * ======================================================
	 * Utility Bar
	 * ======================================================
	 */

	wp_enqueue_script(
		'conferp-utility-bar',
		get_template_directory_uri() . '/assets/js/utility-bar.js',
		array(),
		file_exists( $utility_bar_js_path )
			? filemtime( $utility_bar_js_path )
			: $theme_version,
		true
	);


	/**
	 * ======================================================
	 * Mobile Navigation
	 * ======================================================
	 */

	wp_enqueue_script(
		'conferp-primary-navigation',
		get_template_directory_uri() . '/assets/js/primary-navigation.js',
		array(),
		filemtime( $primary_navigation_js_path ),
		true
	);

	wp_enqueue_script(
		'conferp-mobile-navigation',
		get_template_directory_uri() . '/assets/js/mobile-navigation.js',
		array(),
		file_exists( $mobile_navigation_js_path )
			? filemtime( $mobile_navigation_js_path )
			: $theme_version,
		true
	);


	/**
	 * ======================================================
	 * Hero Carousel
	 * ======================================================
	 *
	 * Controls the institutional Hero Carousel built with
	 * Elementor containers.
	 */

	wp_enqueue_script(
		'conferp-hero-carousel',
		get_template_directory_uri() . '/assets/js/hero-carousel.js',
		array(),
		file_exists( $hero_carousel_js_path )
			? filemtime( $hero_carousel_js_path )
			: $theme_version,
		true
	);

	/**
	 * ======================================================
	 * Global Component — Load More
	 * ======================================================
	 */
	if ( file_exists( $load_more_js_path ) ) {
		wp_enqueue_script(
			'conferp-load-more',
			get_template_directory_uri()
				. '/assets/js/load-more.js',
			array(),
			filemtime( $load_more_js_path ),
			true
		);
	}

	/**
	 * ======================================================
	 * Home — Encontre seu Conrerp
	 * ======================================================
	 * Registrado e carregado exclusivamente pelo enqueue.php.
	 * O script inicializa somente quando encontra o componente.
	 */
	if ( file_exists( $home_conrerps_js_path ) ) {
		wp_enqueue_script(
			'conferp-home-conrerps',
			get_template_directory_uri() . '/assets/js/home-conrerps.js',
			array(),
			filemtime( $home_conrerps_js_path ),
			true
		);
	}

	/**
	 * ======================================================
	 * Home — Links Institucionais
	 * ======================================================
	 * O enqueue.php é o único responsável pelo carregamento do JS.
	 * O script só inicializa quando encontra o carrossel no DOM.
	 */

	if ( file_exists( $home_links_js_path ) ) {
		wp_enqueue_script(
			'conferp-home-links-institucionais',
			get_template_directory_uri() . '/assets/js/home-links-institucionais.js',
			array(),
			filemtime( $home_links_js_path ),
			true
		);
	}

	/**
	 * ======================================================
	 * Bootstrap 5 Bundle
	 * ======================================================
	 *
	 * Includes Popper.
	 */

	wp_enqueue_script(
		'bootstrap',
		get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
		array(),
		'5.3.8',
		true
	);


	/**
	 * ======================================================
	 * CONFERP Theme JavaScript
	 * ======================================================
	 */

	wp_enqueue_script(
		'conferp',
		get_template_directory_uri() . '/assets/js/theme.js',
		array( 'bootstrap' ),
		file_exists( $theme_js_path )
			? filemtime( $theme_js_path )
			: $theme_version,
		true
	);
}

add_action( 'wp_enqueue_scripts', 'conferp_enqueue_assets' );

/** TEMPORÁRIO — Comunicado de implantação, somente na home. */
function conferp_enqueue_home_popup() {
    if ( ! is_front_page() ) { return; }
    $path = get_template_directory() . '/assets/js/home-popup-comunicado.js';
    if ( ! file_exists( $path ) ) { return; }
    $deps = array( 'bootstrap' );
    if ( wp_script_is( 'conferp-cookie-consent', 'enqueued' ) ) {
        $deps[] = 'conferp-cookie-consent';
    }
    wp_enqueue_script( 'conferp-home-popup-comunicado', get_template_directory_uri() . '/assets/js/home-popup-comunicado.js', $deps, filemtime( $path ), true );
}
add_action( 'wp_enqueue_scripts', 'conferp_enqueue_home_popup', 20 );



/**
 * ======================================================
 * ADMIN — Atas e Reuniões
 * ======================================================
 *
 * JavaScript exclusivo do cadastro administrativo.
 *
 * @return void
 */
function conferp_enqueue_atas_admin_assets() {

	$screen = get_current_screen();

	if ( ! $screen ) {
		return;
	}

	// Apenas adicionar/editar Atas e Reuniões.
	if (
		'ata_reuniao' !== $screen->post_type ||
		'post' !== $screen->base
	) {
		return;
	}

	$theme_version = wp_get_theme()->get( 'Version' );

	/**
	 * Asset path used for cache busting.
	 */
	$atas_cadastro_js_path = get_template_directory() . '/assets/js/atas-cadastro.js';

	/**
	 * ======================================================
	 * WordPress Media Library
	 * ======================================================
	 */

	wp_enqueue_media();


	/**
	 * ======================================================
	 * Atas e Reuniões — Cadastro
	 * ======================================================
	 */

	wp_enqueue_script(
		'conferp-atas-cadastro',
		get_template_directory_uri() . '/assets/js/atas-cadastro.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		file_exists( $atas_cadastro_js_path )
			? filemtime( $atas_cadastro_js_path )
			: $theme_version,
		true
	);
}

add_action( 'admin_enqueue_scripts', 'conferp_enqueue_atas_admin_assets' );

/** ADMIN — Portarias: Biblioteca de Mídia e PDF assinado. */
function conferp_enqueue_portarias_admin_assets() {
    $screen = get_current_screen();
    if ( ! $screen || 'portaria' !== $screen->post_type || 'post' !== $screen->base ) { return; }
    $path = get_template_directory() . '/assets/js/portarias-admin.js';
    if ( ! file_exists( $path ) ) { return; }
    wp_enqueue_media();
    wp_enqueue_script( 'conferp-portarias-admin', get_template_directory_uri() . '/assets/js/portarias-admin.js', array( 'jquery', 'media-views' ), filemtime( $path ), true );
}
add_action( 'admin_enqueue_scripts', 'conferp_enqueue_portarias_admin_assets' );

/** ADMIN — Instruções Normativas: PDF oficial e anexos. */
function conferp_enqueue_instrucoes_admin_assets() {
    $screen = get_current_screen();
    if ( ! $screen || 'instrucao_normativa' !== $screen->post_type || 'post' !== $screen->base ) { return; }
    $path = get_template_directory() . '/assets/js/instrucoes-normativas-admin.js';
    if ( ! file_exists( $path ) ) { return; }
    wp_enqueue_media();
    wp_enqueue_script( 'conferp-instrucoes-admin', get_template_directory_uri() . '/assets/js/instrucoes-normativas-admin.js', array( 'jquery', 'media-views' ), filemtime( $path ), true );
}
add_action( 'admin_enqueue_scripts', 'conferp_enqueue_instrucoes_admin_assets' );

/** ADMIN — Contratos: Biblioteca de Mídia, PDF original e documentos vinculados. */
function conferp_enqueue_contratos_admin_assets() {
    $screen = get_current_screen();
    if ( ! $screen || 'contrato' !== $screen->post_type || 'post' !== $screen->base ) { return; }
    $path = get_template_directory() . '/assets/js/contratos-admin.js';
    if ( ! file_exists( $path ) ) { return; }
    wp_enqueue_media();
    wp_enqueue_script( 'conferp-contratos-admin', get_template_directory_uri() . '/assets/js/contratos-admin.js', array( 'jquery', 'media-views' ), filemtime( $path ), true );
}
add_action( 'admin_enqueue_scripts', 'conferp_enqueue_contratos_admin_assets' );

