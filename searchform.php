<?php
/**
 * Bootstrap input group search form (used by get_search_form()).
 *
 * @package basetheme
 */

$basetheme_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $basetheme_id ); ?>"><?php esc_html_e( 'Search for:', 'basetheme' ); ?></label>
	<div class="input-group">
		<input type="search" id="<?php echo esc_attr( $basetheme_id ); ?>" class="form-control" placeholder="<?php esc_attr_e( 'Search…', 'basetheme' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
		<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search', 'basetheme' ); ?></button>
	</div>
</form>
