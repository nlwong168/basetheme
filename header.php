<?php
/**
 * Site header: <head>, skip link, navbar. Opens <main>, which footer.php closes.
 *
 * @package basetheme
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="visually-hidden-focusable" href="#main"><?php esc_html_e( 'Skip to content', 'basetheme' ); ?></a>

<header class="site-header">
	<nav class="navbar navbar-expand-lg bg-body-tertiary" aria-label="<?php esc_attr_e( 'Primary', 'basetheme' ); ?>">
		<div class="container">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-nav" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'basetheme' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="primary-nav">
				<?php
				wp_nav_menu( [
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0',
					'fallback_cb'    => false,
					'depth'          => 2,
					'walker'         => new Basetheme_Nav_Walker(),
				] );
				?>
			</div>
		</div>
	</nav>
</header>

<main id="main" class="site-main py-5">
