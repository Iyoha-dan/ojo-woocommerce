<?php
/** Òjò theme: loads its stylesheet. Colours, type and spacing live in theme.json. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ojo', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );
add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
} );
