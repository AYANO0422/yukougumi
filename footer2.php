<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$the_theme = wp_get_theme();
$version = "?ver=".$the_theme->get( 'Version' );

?>

<?php include_once(get_stylesheet_directory() . '/global-templates/footer-nav.php'); ?>


<?php // Closing div#page from header.php. ?>
</div><!-- #page -->



<?php wp_footer(); ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>