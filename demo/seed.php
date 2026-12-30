<?php
/**
 * Stocks the demo shop: settings, delivery prices and Òjò's ten products.
 * Runs once, from the blueprint, after WooCommerce and the plugin are active.
 */

require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

// WooCommerce's own install steps normally wait for the first admin visit.
WC_Install::install();
WC_Install::create_pages();
wp_set_current_user( 1 );

$settings = array(
	'blogname'                        => 'Òjò',
	'blogdescription'                 => 'Perfume and body spray that smell like Lagos rain',
	'permalink_structure'             => '/%postname%/',
	'woocommerce_coming_soon'         => 'no',
	'woocommerce_store_city'          => 'Lagos',
	'woocommerce_default_country'     => 'NG:LA',
	'woocommerce_currency'            => 'NGN',
	'woocommerce_price_num_decimals'  => '0',
	'woocommerce_onboarding_profile'  => array( 'skipped' => true ),
	'woocommerce_task_list_hidden'    => 'yes',
	'woocommerce_enable_reviews'      => 'no',
	'woocommerce_cod_settings'        => array(
		'enabled'     => 'yes',
		'title'       => 'Pay on delivery (demo)',
		'description' => 'This is a demo shop. No money is taken and nothing is sent.',
	),
);
foreach ( $settings as $name => $value ) {
	update_option( $name, $value );
}

// Delivery: one price for Lagos, one for the rest of Nigeria.
foreach ( array( array( 'Lagos', 'NG:LA', 'state', '3500' ), array( 'Other states', 'NG', 'country', '6500' ) ) as $i => $row ) {
	list( $name, $code, $type, $cost ) = $row;
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( $name );
	$zone->set_zone_order( $i );
	$zone->add_location( $code, $type );
	$zone->save();
	$method = $zone->add_shipping_method( 'flat_rate' );
	update_option( "woocommerce_flat_rate_{$method}_settings", array( 'title' => 'Delivery', 'tax_status' => 'none', 'cost' => $cost ) );
}

// The pictures are already the right size, so skip making eight more copies of each.
add_filter( 'intermediate_image_sizes_advanced', '__return_empty_array' );

foreach ( json_decode( file_get_contents( __DIR__ . '/products.json' ), true ) as $order => $item ) {
	$upload = wp_upload_bits( $item['slug'] . '.webp', null, file_get_contents( __DIR__ . "/images/{$item['image']}.webp" ) );
	$image  = wp_insert_attachment( array( 'post_title' => $item['name'], 'post_mime_type' => 'image/webp' ), $upload['file'] );
	wp_update_attachment_metadata( $image, wp_generate_attachment_metadata( $image, $upload['file'] ) );
	update_post_meta( $image, '_wp_attachment_image_alt', $item['alt'] );

	$has_sizes = count( $item['sizes'] ) > 1;
	$product   = $has_sizes ? new WC_Product_Variable() : new WC_Product_Simple();
	$product->set_name( $item['name'] );
	$product->set_slug( $item['slug'] );
	$product->set_menu_order( $order );
	$product->set_short_description( $item['line'] );
	$product->set_description( $item['description'] . "\n\n" . $item['care'] );
	$product->set_image_id( $image );
	$product->update_meta_data( '_scent_wear', $item['wear'] );
	$product->update_meta_data( '_scent_first', $item['scent'][0] );
	$product->update_meta_data( '_scent_next', $item['scent'][1] );
	$product->update_meta_data( '_scent_last', $item['scent'][2] );

	if ( $has_sizes ) {
		$size = new WC_Product_Attribute();
		$size->set_name( 'Size' );
		$size->set_options( array_column( $item['sizes'], 'label' ) );
		$size->set_visible( true );
		$size->set_variation( true );
		$product->set_attributes( array( $size ) );
		$product->set_default_attributes( array( 'size' => $item['sizes'][0]['label'] ) );
	} else {
		$product->set_regular_price( $item['sizes'][0]['price'] );
	}
	$id = $product->save();

	if ( $has_sizes ) {
		foreach ( $item['sizes'] as $row ) {
			$variation = new WC_Product_Variation();
			$variation->set_parent_id( $id );
			$variation->set_attributes( array( 'size' => $row['label'] ) );
			$variation->set_regular_price( $row['price'] );
			$variation->save();
		}
		WC_Product_Variable::sync( $id );
	}
}

// WordPress's sample post and page don't belong in a shop.
wp_delete_post( 1, true );
wp_delete_post( 2, true );
flush_rewrite_rules();
echo 'Shop ready: ' . count( wc_get_products( array( 'limit' => -1, 'return' => 'ids' ) ) ) . " products\n";
