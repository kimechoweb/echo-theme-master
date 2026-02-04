<?php
/**
 * Understrap enqueue scripts
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'understrap_scripts' ) ) {
	/**
	 * Load theme's JavaScript and CSS sources.
	 */
	function understrap_scripts() {
		// Get the theme data.
		$the_theme     = wp_get_theme();
		$theme_version = $the_theme->get( 'Version' );
		$suffix        = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

		// Theme CSS & JS
		$theme_styles     = "/css/theme{$suffix}.css";
		$theme_scripts    = "/js/theme{$suffix}.js";
		$css_version      = $theme_version . '.' . filemtime( get_template_directory() . $theme_styles );
		$js_version       = $theme_version . '.' . filemtime( get_template_directory() . $theme_scripts );

		wp_enqueue_style( 'understrap-styles', get_template_directory_uri() . $theme_styles, array(), $css_version );

		// Swiper CSS
		wp_enqueue_style( 'swiper', get_template_directory_uri() . '/css/swiper.min.css', array(), $theme_version );
		// (Optional) If you want to include the non-minified version instead:
		// wp_enqueue_style( 'swiper', get_template_directory_uri() . '/css/swiper.css', array(), $theme_version );

		// Fix offcanvas icon behind admin bar
		if ( is_admin_bar_showing() ) {
			understrap_offcanvas_admin_bar_inline_styles();
		}

		wp_enqueue_style('tinyslider_css', get_template_directory_uri() . '/css/tiny-slider.css');

		wp_enqueue_script( 'jquery' );

		// Theme JS
		wp_enqueue_script( 'understrap-scripts', get_template_directory_uri() . $theme_scripts, array(), $js_version, true );

		// Navigation script
		wp_enqueue_script( 'understrap-navigation', get_template_directory_uri() . '/js/navigation.js', array( 'jquery' ), $theme_version, true );

		// Tiny slider
		wp_enqueue_script('tinyslider_js', get_template_directory_uri() . '/js/tiny-slider.js', array('jquery'));
		
		// fslightbox script
		wp_enqueue_script( 'understrap-fslightbox', get_template_directory_uri() . '/js/fslightbox.js', array( 'jquery' ), $theme_version, true );

		// glightbox css
		wp_register_style('glightboxcss', get_template_directory_uri() . '/css/glightbox.min.css', array(), '1.0', 'all');
		wp_enqueue_style('glightboxcss'); // Enqueue it!

		// glightbox js
		wp_register_script('glightboxjs', get_template_directory_uri() . '/js/glightbox.min.js', array('jquery'), '1.0.0'); // Custom scripts
		wp_enqueue_script('glightboxjs'); // Enqueue it!

		// Swiper JS
		wp_enqueue_script( 'swiper', get_template_directory_uri() . '/js/swiper-bundle.min.js', array(), $theme_version, true );
		// (Optional) If you want the unminified version instead:
		// wp_enqueue_script( 'swiper', get_template_directory_uri() . '/js/swiper.js', array(), $theme_version, true );

		// Comment reply
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'understrap_scripts' );

if ( ! function_exists( 'understrap_offcanvas_admin_bar_inline_styles' ) ) {
	/**
	 * Add inline styles for the offcanvas component if the admin bar is visible.
	 */
	function understrap_offcanvas_admin_bar_inline_styles() {
		$navbar_type = get_theme_mod( 'understrap_navbar_type', 'collapse' );
		if ( 'offcanvas' !== $navbar_type ) {
			return;
		}

		$css = '
		body.admin-bar .offcanvas.show {
			margin-top: 32px;
		}
		@media screen and (max-width: 782px) {
			body.admin-bar .offcanvas.show {
				margin-top: 46px;
			}
		}';
		wp_add_inline_style( 'understrap-styles', $css );
	}
}