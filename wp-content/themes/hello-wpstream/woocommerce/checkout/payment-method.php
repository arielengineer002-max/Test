<?php
/**
 * Output a single payment method
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     3.5.0
 *
 * @var WC_Payment_Gateway $gateway
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<li class="list-unstyled wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?>">

	<div class="form-check mb-3">
		<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio form-check-input" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>"/>
		<label class="form-check-label" for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">
			<?php echo wp_kses_post( $gateway->get_title() ); /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped */ ?>
			<?php echo wp_kses_post( $gateway->get_icon() ); /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped */ ?>
		</label>
	</div>

	<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
		<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>" <?php if ( ! $gateway->chosen ) : /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>style="display:none;" <?php endif; /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>>
			<?php echo trim($gateway->payment_fields()); ?>
		</div>
	<?php endif; ?>
</li>