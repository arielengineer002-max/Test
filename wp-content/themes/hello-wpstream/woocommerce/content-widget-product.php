<?php
/**
 * The template for displaying product widget entries.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woo.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! is_a( $product, 'WC_Product' ) ) {
	return;
}

?>
<li>
	<?php
	if ( class_exists( 'Wpstream_Player' ) ) {
		$unit_card_type = wpstream_video_item_card_selector();
		get_template_part(
			$unit_card_type,
			'',
			array(
				'class' => '',
			)
		);
	}
	?>
</li>
