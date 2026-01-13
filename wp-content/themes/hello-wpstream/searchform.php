<?php
/**
 * This is a search form template
 *
 * @package wpstream-theme
 */

?>
<!-- Search Button Outline Secondary Right -->
<form class="searchform input-group" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="text" name="s" class="form-control" placeholder="<?php esc_attr_e( 'Search', 'hello-wpstream' ); ?>">
	<button type="submit" class="input-group-text btn btn-outline-secondary">
		<i class="fa-solid fa-magnifying-glass"></i><span class="visually-hidden-focusable"><?php esc_html_e( 'Search', 'hello-wpstream' ); ?></span>
	</button>
</form>