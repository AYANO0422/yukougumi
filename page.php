<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
$the_theme = wp_get_theme();
$version = "?ver=".$the_theme->get( 'Version' );

?>

<div id="page-wrapper">
  <div id="content" tabindex="-1">
    <main class="site-main" id="main">
      <section id="herohead">
        <div class="container">
          <div class="row justify-content-center align-items-center">
            <div class="col-12">
              
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </section><!-- /#herohead -->
    
      <?php get_template_part("./assets/common/inc/contactSection");?>
    </main>
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();