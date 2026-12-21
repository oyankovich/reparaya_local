<?php
/**
 * Funciones del tema ReparaYa Grupo 4.
 */

if ( ! function_exists( 'reparaya_grupo_4_setup' ) ) {
	function reparaya_grupo_4_setup() {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'reparaya_grupo_4_setup' );

if ( ! function_exists( 'reparaya_grupo_4_enqueue_styles' ) ) {
	function reparaya_grupo_4_enqueue_styles() {
		wp_enqueue_style(
			'reparaya-grupo-4-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'reparaya_grupo_4_enqueue_styles' );