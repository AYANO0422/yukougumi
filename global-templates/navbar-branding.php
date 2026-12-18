<?php
/**
 * Navbar branding
 *
 * @package Understrap
 * @since 1.2.0
 */

defined( 'ABSPATH' ) || exit;
?>

<?php if ( is_front_page() || is_home() ) : ?>

	<h1 class="navbar-brand mb-0">
		<a class="navbar-brand"
			rel="home"
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			itemprop="url">

			<img
    		  id="brand-logo"
              src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/logo.svg"
              alt="<?php bloginfo('name'); ?>"
              width="240"
            >
		</a>
	</h1>

<?php else : ?>

	<a class="navbar-brand mb-0"
		rel="home"
		href="<?php echo esc_url( home_url( '/' ) ); ?>"
		itemprop="url">

		<img
    		  id="brand-logo"
              src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/logo.svg"
              alt="<?php bloginfo('name'); ?>"
              width="240"
            >

	
	</a>

<?php endif; ?>