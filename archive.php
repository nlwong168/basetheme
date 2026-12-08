<?php
/**
 * Category, tag, date and author archives.
 *
 * @package basetheme
 */

get_header();
?>
<div class="container">
	<header class="mb-4">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<div class="lead text-body-secondary">', '</div>' ); ?>
	</header>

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
