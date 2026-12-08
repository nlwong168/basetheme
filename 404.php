<?php
/**
 * Not found.
 *
 * @package basetheme
 */

get_header();
?>
<div class="container text-center py-5">
	<p class="display-1 fw-bold">404</p>
	<h1 class="h3 mb-3"><?php esc_html_e( 'That page can’t be found.', 'basetheme' ); ?></h1>
	<p class="text-body-secondary mb-4"><?php esc_html_e( 'Try a search, or head back home.', 'basetheme' ); ?></p>
	<div class="mx-auto mb-4" style="max-width: 28rem;"><?php get_search_form(); ?></div>
	<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'basetheme' ); ?></a>
</div>
<?php
get_footer();
