<?php
/**
 * Small template helpers. Add your own here instead of repeating markup in templates.
 *
 * @package basetheme
 */

defined( 'ABSPATH' ) || exit;

/** "Posted on <date> by <author>" line for posts. */
function basetheme_posted_on(): void {
	printf(
		'<p class="entry-meta text-body-secondary small mb-2"><time datetime="%1$s">%2$s</time> &middot; %3$s</p>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html( get_the_author() )
	);
}

/** Bootstrap-styled numbered pagination for archives. */
function basetheme_pagination(): void {
	$links = paginate_links( [ 'type' => 'array', 'prev_text' => '&laquo;', 'next_text' => '&raquo;' ] );
	if ( ! $links ) {
		return;
	}
	echo '<nav aria-label="' . esc_attr__( 'Posts navigation', 'basetheme' ) . '"><ul class="pagination justify-content-center">';
	foreach ( $links as $link ) {
		$active = str_contains( $link, 'current' ) ? ' active' : '';
		echo '<li class="page-item' . $active . '">' . str_replace( 'page-numbers', 'page-link', $link ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- core-generated markup.
	}
	echo '</ul></nav>';
}
