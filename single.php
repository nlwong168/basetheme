<?php
/**
 * Single blog post.
 *
 * @package basetheme
 */

get_header();
?>
<div class="container">
	<div class="row justify-content-center">
		<div class="col-lg-8">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="mb-4">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<?php basetheme_posted_on(); ?>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="mb-4"><?php the_post_thumbnail( 'large', [ 'class' => 'img-fluid rounded' ] ); ?></figure>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages();
						?>
					</div>
				</article>

				<?php
				the_post_navigation( [
					'class'     => 'post-navigation my-5',
					'prev_text' => '&larr; %title',
					'next_text' => '%title &rarr;',
				] );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
	</div>
</div>
<?php
get_footer();
