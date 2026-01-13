<?php
/**
 * The template for displaying product content within loops
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

if ( get_post_type( $product->get_id() ) ) {
	get_template_part('template-parts/single/video-cards/video-card-v1');
} else {
	if ( class_exists( 'Wpstream_Player') ) {
		$unit_card_type = wpstream_video_item_card_selector();
		get_template_part(
			$unit_card_type,
			'',
			array(
				'class' => 'col-md-6 col-lg-4 col-xxl-3 mb-4',
			)
		);
	}
}
