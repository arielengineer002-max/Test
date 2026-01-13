<?php
/**
 * My Account > Subscriptions page
 *
 * @author   Prospress
 * @category WooCommerce Subscriptions/Templates
 * @version  1.0.0 - Migrated from WooCommerce Subscriptions v2.0.15
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="wpstream-subscriptions">
<h2><?php esc_html_e('My subscriptions','hello-wpstream');?></h2>

<?php

WCS_Template_Loader::get_my_subscriptions( $current_page );
?>
</div>