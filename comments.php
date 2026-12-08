<?php
/**
 * Comments list + form.
 *
 * @package basetheme
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area mt-5">
	<?php if ( have_comments() ) : ?>
		<h2 class="h4 mb-4">
			<?php
			/* translators: %s: number of comments. */
			printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'basetheme' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comment-list list-unstyled">
			<?php wp_list_comments( [ 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ] ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form( [
		'class_submit'  => 'btn btn-primary',
		'title_reply'   => __( 'Leave a comment', 'basetheme' ),
	] );
	?>
</section>
