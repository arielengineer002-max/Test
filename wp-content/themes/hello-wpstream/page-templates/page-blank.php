<?php
/**
 * Template Name: Blank
 *
 * @link    https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package wpstream-theme
 */

get_header();
?>

	<div id="content" class="site-content">
		<div id="primary" class="content-area">

			<!-- Hook to add something nice -->
			<?php wpstream_bs_after_primary(); ?>

			<main id="main" class="site-main">

				<div class="entry-content">
					<?php the_post(); ?>
					<?php the_content(); ?>
				</div>

			</main>

		</div>
	</div>

<?php
get_footer();