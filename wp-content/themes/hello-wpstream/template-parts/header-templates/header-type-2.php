<?php
/**
 * Header type 2 template
 *
 * @package wpstream-theme
 */

?>

<header id="masthead" class="site-header header-2">

	<nav id="nav-main" class="navbar navbar-expand-lg">
		<div class="<?php echo esc_attr( wpstream_theme_header_container_class() ); ?>">
			<!-- Offcanvas Navbar -->
			<?php require get_template_directory() . '/template-parts/header-templates/header-offcanvas-navigation-type2.php'; ?>
		</div><!-- wpstream_theme_container_class(); -->
	</nav><!-- .navbar -->


</header><!-- #masthead -->