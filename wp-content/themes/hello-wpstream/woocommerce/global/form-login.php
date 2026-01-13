<?php
/**
 * Login form
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.2.0
 *
 * @var bool   $hidden
 * @var string $message
 * @var string $redirect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( is_user_logged_in() ) {
	return;
}

?>
<form class="woocommerce-form woocommerce-form-login login" method="post" <?php echo esc_attr( $hidden ) ? 'style="display:none;"' : ''; ?>>

	<div class="card mb-3">

		<div class="card-body">

			<?php do_action( 'woocommerce_login_form_start' ); ?>

	<?php echo ( $message ) ? wpautop( wptexturize( $message ) ) : ''; // @codingStandardsIgnoreLine ?>

			<p class="form-row form-row-first">
				<label for="username"><?php esc_html_e( 'Username or email', 'hello-wpstream' ); ?>&nbsp;<span class="required">*</span></label>
				<input type="text" class="input-text form-control" name="username" id="username" autocomplete="username" required aria-required="true" />
			</p>
			<p class="form-row form-row-last">
				<label for="password"><?php esc_html_e( 'Password', 'hello-wpstream' ); ?>&nbsp;<span class="required">*</span></label>
				<input class="input-text form-control" type="password" name="password" id="password" autocomplete="current-password"/>
			</p>
			<div class="clear"></div>

			<?php do_action( 'woocommerce_login_form' ); ?>

			<div class="form-check mb-3">
				<input name="rememberme" type="checkbox" class="form-check-input" id="rememberme" value="forever"/>
				<label class="form-check-label" for="rememberme"><?php _e( 'Remember me', 'hello-wpstream' ); ?></label>
			</div>

			<p class="form-row">
				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>"/>
				<button type="submit" class="btn btn-outline-primary woocommerce-form-login__submit<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="login" value="<?php esc_attr_e( 'Login', 'hello-wpstream' ); ?>"><?php esc_html_e( 'Login', 'hello-wpstream' ); ?></button>
			</p>
			<p class="lost_password mt-3 mb-0">
				<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'hello-wpstream' ); ?></a>
			</p>

			<div class="clear"></div>

			<?php do_action( 'woocommerce_login_form_end' ); ?>

		</div><!-- card-body -->

	</div><!-- card -->

</form>