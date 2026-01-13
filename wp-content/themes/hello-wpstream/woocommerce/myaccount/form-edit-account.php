<?php
/**
 * Edit account form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-edit-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.7.0
 */

defined( 'ABSPATH' ) || exit;
do_action( 'woocommerce_before_edit_account_form' );
?>


<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

<?php
if ( class_exists( 'Wpstream_Player' ) ) {
	require WPSTREAM_PLUGIN_PATH . '/hello-wpstream/template-parts/dashboard-templates/general-template-edit-account.php';
}
?>

<?php do_action( 'woocommerce_edit_account_form' ); ?>
<?php do_action( 'woocommerce_edit_account_form_end' ); ?>


<?php
do_action( 'woocommerce_after_edit_account_form' );
