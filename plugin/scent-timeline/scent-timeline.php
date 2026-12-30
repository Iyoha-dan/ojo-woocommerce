<?php
/**
 * Plugin Name:          Scent Timeline for WooCommerce
 * Description:          Adds scent fields to WooCommerce products and shows how each scent changes through the day.
 * Version:              1.0.0
 * Author:               Daniel Iyoha
 * Requires at least:    6.6
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * WC requires at least: 9.0
 * License:              GPL-2.0-or-later
 * Text Domain:          scent-timeline
 *
 * @package ScentTimeline
 */

namespace ScentTimeline;

defined( 'ABSPATH' ) || exit;

/** The three text fields, in the order a wearer smells them. The keys are the meta keys in the database. */
function note_fields() {
	return array(
		'_scent_first' => __( 'First notes', 'scent-timeline' ),
		'_scent_next'  => __( 'Middle notes', 'scent-timeline' ),
		'_scent_last'  => __( 'Last notes', 'scent-timeline' ),
	);
}

/** A perfume lasts longer than a body spray, so each type has its own times. */
function wear_types() {
	return array(
		'perfume' => array(
			'label' => __( 'Perfume (up to 8 hours)', 'scent-timeline' ),
			'times' => array(
				'_scent_first' => __( 'First 15 minutes', 'scent-timeline' ),
				'_scent_next'  => __( 'Next 3 hours', 'scent-timeline' ),
				'_scent_last'  => __( 'Up to 8 hours', 'scent-timeline' ),
			),
		),
		'spray'   => array(
			'label' => __( 'Body spray (up to 3 hours)', 'scent-timeline' ),
			'times' => array(
				'_scent_first' => __( 'First 10 minutes', 'scent-timeline' ),
				'_scent_next'  => __( 'Next hour', 'scent-timeline' ),
				'_scent_last'  => __( 'Up to 3 hours', 'scent-timeline' ),
			),
		),
	);
}

/** 1. Show the fields in the product editor, on the General tab. */
function show_fields() {
	echo '<div class="options_group">';

	woocommerce_wp_select(
		array(
			'id'      => '_scent_wear',
			'label'   => __( 'Scent type', 'scent-timeline' ),
			'options' => wp_list_pluck( wear_types(), 'label' ),
		)
	);

	foreach ( note_fields() as $key => $label ) {
		woocommerce_wp_text_input(
			array(
				'id'          => $key,
				'label'       => $label,
				'placeholder' => __( 'e.g. Bitter orange, crushed leaf', 'scent-timeline' ),
				'desc_tip'    => true,
				'description' => __( 'Shown on the product page. Leave empty to hide this step.', 'scent-timeline' ),
			)
		);
	}

	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', __NAMESPACE__ . '\show_fields' );

/**
 * 2. Save the fields. WooCommerce has already checked the nonce and the user's permission,
 * and saves the product itself straight after this hook.
 *
 * @param \WC_Product $product Product being saved.
 */
function save_fields( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checks it before this hook.
	if ( isset( $_POST['_scent_wear'] ) ) {
		$wear = sanitize_key( wp_unslash( $_POST['_scent_wear'] ) );
		$product->update_meta_data( '_scent_wear', isset( wear_types()[ $wear ] ) ? $wear : 'perfume' );
	}

	foreach ( array_keys( note_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', __NAMESPACE__ . '\save_fields' );

/**
 * 3. Build the timeline. Empty steps are left out, and a product with no notes shows nothing.
 *
 * @param \WC_Product $product Product to show.
 * @return string Escaped HTML.
 */
function timeline_html( $product ) {
	$types = wear_types();
	$wear  = $product->get_meta( '_scent_wear' );
	$times = isset( $types[ $wear ] ) ? $types[ $wear ]['times'] : $types['perfume']['times'];
	$steps = '';

	foreach ( $times as $key => $time ) {
		$notes = $product->get_meta( $key );
		if ( '' !== $notes ) {
			$steps .= sprintf( '<li><span class="scent-timeline__time">%s</span> <span class="scent-timeline__notes">%s</span></li>', esc_html( $time ), esc_html( $notes ) );
		}
	}

	if ( '' === $steps ) {
		return '';
	}

	wp_enqueue_style( 'scent-timeline' );

	return sprintf(
		'<section class="scent-timeline" aria-labelledby="scent-timeline-title"><h2 id="scent-timeline-title" class="scent-timeline__title">%s</h2><ol>%s</ol></section>',
		esc_html__( 'How it changes on you', 'scent-timeline' ),
		$steps
	);
}

/** 4a. Block themes: a "Scent timeline" block to place anywhere in the product template. */
function register() {
	wp_register_style( 'scent-timeline', plugins_url( 'scent-timeline.css', __FILE__ ), array(), '1.0.0' );

	register_block_type(
		'scent-timeline/timeline',
		array(
			'api_version'     => 3,
			'title'           => __( 'Scent timeline', 'scent-timeline' ),
			'category'        => 'woocommerce',
			'icon'            => 'clock',
			'uses_context'    => array( 'postId' ),
			'supports'        => array( 'autoRegister' => true ),
			'render_callback' => function ( $attributes, $content, $block ) {
				$product = function_exists( 'wc_get_product' ) ? wc_get_product( $block->context['postId'] ?? get_the_ID() ) : false;
				return $product ? timeline_html( $product ) : '';
			},
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register' );

/** 4b. Classic themes: straight after the short description (which WooCommerce prints at 20). */
function show_in_classic_theme() {
	global $product;
	if ( ! wp_is_block_theme() && $product instanceof \WC_Product ) {
		echo timeline_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in timeline_html().
	}
}
add_action( 'woocommerce_single_product_summary', __NAMESPACE__ . '\show_in_classic_theme', 25 );
