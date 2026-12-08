<?php
/**
 * A post as a Bootstrap card. Used by index, archive and search.
 *
 * @package basetheme
 */
?>
<div class="col-md-6 col-lg-4">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'card h-100' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php the_post_thumbnail( 'medium_large', [ 'class' => 'card-img-top' ] ); ?>
			</a>
		<?php endif; ?>
		<div class="card-body">
			<?php basetheme_posted_on(); ?>
			<?php the_title( '<h2 class="card-title h5"><a class="stretched-link text-reset text-decoration-none" href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
			<div class="card-text"><?php the_excerpt(); ?></div>
		</div>
	</article>
</div>
