<?php
/**
 * Header search
 *
 * @package wpstream-theme
 */

?>
<form method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="fildersec">
	<?php  echo  wpestream_dropdown_for_search_bootstrap('wpestream-search-topbar');?>
	</label>
	<label class="search-field-label">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'hello-wpstream' ); ?></span>
		<input type="search" class="search-field" placeholder="<?php esc_attr( 'Search', 'hello-wpstream' ); ?>" value="<?php echo get_search_query(); ?>" name="s"/>
	</label>
	<button type="submit" class="input-group-text btn btn-outline-secondary">
		<i class="fa-solid fa-magnifying-glass"></i><span class="visually-hidden-focusable"><?php esc_html_e( 'Search', 'hello-wpstream' ); ?></span>
	</button>
	<!-- <button class="closeBtn"></button> -->
</form>