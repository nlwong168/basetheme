<?php
/**
 * Static pages.
 *
 * @package basetheme
 */

get_header();
?>
<div class="container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php the_title( '<h1 class="entry-title mb-4">', '</h1>' ); ?>
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
