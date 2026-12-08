<?php
/**
 * Closes <main>, outputs the footer and wp_footer().
 *
 * @package basetheme
 */
?>
</main>

<footer class="site-footer border-top py-4">
	<div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
		<p class="mb-0 small">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<?php
		wp_nav_menu( [
			'theme_location' => 'footer',
			'container'      => false,
			'menu_class'     => 'nav small',
			'fallback_cb'    => false,
			'depth'          => 1,
		] );
		?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
