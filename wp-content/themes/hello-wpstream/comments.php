<?php
/**
 * The template for displaying comments
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link    https://codex.wordpress.org/Template_Hierarchy
 *
 * @package wpstream-theme
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php

	// You can start editing here -- including this comment!

	if ( have_comments() ) :

		?>

		<h2 class="comments-title mb-4">
			<?php

			$comments_number = get_comments_number();

			if ( '1' === $comments_number ) {
				/* translators: %s: post title */

				echo esc_html( sprintf( _x( 'One Comment &ldquo;%s&rdquo;', 'comments title', 'hello-wpstream' ), get_the_title() ) );
			} else {
				echo esc_html( sprintf( /* translators: 1: number of comments, 2: post title */ _nx( '%1$s Comment on &ldquo;%2$s&rdquo;', '%1$s Comments on &ldquo;%2$s&rdquo;', $comments_number, 'comments title', 'hello-wpstream' ), number_format_i18n( $comments_number ), get_the_title() ) );
			}

			?>

		</h2><!-- .comments-title -->
		<?php
		if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // Are there comments to navigate through?

			?>

			<nav id="comment-nav-above" class="navigation comment-navigation" role="navigation">
				<h2 class="screen-reader-text"><?php esc_html_e( 'Comment navigation', 'hello-wpstream' ); ?></h2>

				<div class="nav-links">
					<div class="nav-previous"><?php previous_comments_link( esc_html__( 'Older Comments', 'hello-wpstream' ) ); ?></div>

					<div class="nav-next"><?php next_comments_link( esc_html__( 'Newer Comments', 'hello-wpstream' ) ); ?></div>

				</div><!-- .nav-links -->
			</nav><!-- #comment-nav-above -->
			<?php
		endif; // Check for comment navigation.

		?>

		<ul class="comment-list">
			<?php

			wp_list_comments(
				array(
					'callback'    => 'wpstream_theme_comment',
					'avatar_size' => 128,
				)
			);

			?>

		</ul><!-- .comment-list -->
		<?php
		if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // Are there comments to navigate through?

			?>

			<nav id="comment-nav-below" class="navigation comment-navigation" role="navigation">
				<h2 class="screen-reader-text"><?php esc_html_e( 'Comment navigation', 'hello-wpstream' ); ?></h2>

				<div class="nav-links pagination justify-content-center">
					<div class="nav-previous page-item"><?php previous_comments_link( esc_html__( 'Older Comments', 'hello-wpstream' ) ); ?></div>

					<div class="nav-next page-item"><?php next_comments_link( esc_html__( 'Newer Comments', 'hello-wpstream' ) ); ?></div>

				</div><!-- .nav-links -->
			</nav><!-- #comment-nav-below -->
			<?php

		endif; // Check for comment navigation.

	endif; // Check for have_comments().

	// If comments are closed and there are comments, let's leave a little note, shall we?

	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :

		?>

		<p class="no-comments alert alert-info"><?php esc_html_e( 'Comments are closed.', 'hello-wpstream' ); ?></p>

		<?php
	endif;

	?>



	<?php
	$commenter = wp_get_current_commenter();
	comment_form(
		array(
			'id_form'           => 'commentform',
			'id_submit'         => 'commentsubmit',
			'title_reply'       => __( 'Leave a Comment', 'hello-wpstream' ),
			/* translators: %s: post title */
			'title_reply_to'    => __( 'Leave a Comment to %s', 'hello-wpstream' ),
			'cancel_reply_link' => __( 'Cancel', 'hello-wpstream' ),
			'label_submit'      => __( 'Post Comment', 'hello-wpstream' ),
			'comment_field'     => '<p><textarea placeholder="' . __( 'Start typing...', 'hello-wpstream' ) . '" id="comment" class="form-control" name="comment" cols="45" rows="8" aria-required="true"></textarea></p>',
			'fields'            => apply_filters(
				'comment_form_default_fields',
				array(
					'author' => '<p class="comment-form-author"><input id="author" class="form-control" placeholder="' . __( 'Name*', 'hello-wpstream' ) . '" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30" /></p>',
					'email'  => '<p class="comment-form-email"><input class="form-control" id="email" placeholder="' . __( 'Email* (will not be published)', 'hello-wpstream' ) . '" name="email" type="text" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30" /></p>',
					'url'    => '<p class="comment-form-url"><input class="form-control" id="url" name="url" placeholder="' . __( 'Website', 'hello-wpstream' ) . '" type="text" value="' . esc_attr( $commenter['comment_author_url'] ) . '" size="30" /></p>',
				)
			),
		)
	);

	?>

</div><!-- #comments -->
