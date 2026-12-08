<?php
/**
 * Search results.
 *
 * @package basetheme
 */

get_header();
?>
<div class="container">
	<h1 class="mb-4">
		<?php
		/* translators: %s: search query. */
		printf( esc_html__( 'Results for “%s”', 'basetheme' ), esc_html( get_search_query() ) );
		?>
	</h1>

	<?php if ( have_posts() ) : ?>
		<div class="row g-4">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>
		<div class="mt-5"><?php basetheme_pagination(); ?></div>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
