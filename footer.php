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

<!-- YouTubeモーダル -->
<div class="youtubeModal" id="youtubeModal">
      <div class="youtubeModalOverlay"></div>
      <div class="youtubeModalContent">
        <button
          type="button"
          class="youtubeModalClose"
          aria-label="閉じる"
        >
          <span></span>
          <span></span>
        </button>
        <div class="youtubeModalVideo">
          <iframe
            src=""
            title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen>
          </iframe>
        </div>
      </div><!-- /.youtubeModalContent -->
    </div><!-- /.youtubeModal -->

<?php wp_footer(); ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>