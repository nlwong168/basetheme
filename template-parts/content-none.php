<?php
/**
 * Shown when a query returns no posts.
 *
 * @package basetheme
 */
?>
<div class="text-center py-5">
	<h2 class="h4"><?php esc_html_e( 'Nothing here yet.', 'basetheme' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p class="text-body-secondary"><?php esc_html_e( 'No results matched your search. Try different words.', 'basetheme' ); ?></p>
		<div class="mx-auto" style="max-width: 28rem;"><?php get_search_form(); ?></div>
	<?php endif; ?>
</div>
