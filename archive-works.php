<?php
/**
 * Works archive template
 *
 * @package Understrap
 */

defined( 'ABSPATH' ) || exit;

get_header();

$the_theme = wp_get_theme();
$version = "?ver=" . $the_theme->get( 'Version' );
?>

<div id="page-wrapper">
  <div id="content" tabindex="-1">
    <main class="site-main" id="main">

      <section id="herohead">
        <div class="overlayer">
          <div class="head_titarea">
            <div class="pageJPTitle">施工実績</div>
            <h1 class="pageTitle">WORKS</h1>
          </div>
        </div>
      </section><!-- /#herohead -->


      <div id="works">

	  <section id="breadcrumb">
	  <div class="container">
	    <div class="row justify-content-center">
		  <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
	    </div><!-- /.row -->
	  </div><!-- /.container -->
  	</section><!-- /#breadcrumb -->


        <section id="worksList">
          <div class="container">

            <?php if ( have_posts() ) : ?>

              <div class="row worksList_row">

    <?php while (have_posts()) : the_post(); ?>

        <?php get_template_part('global-templates/works-card'); ?>

    <?php endwhile; ?>

</div><!-- /.row -->


<div class="worksPagination">
    <?php understrap_pagination(); ?>
</div><!-- /.worksPagination -->


<?php else : ?>

    <p class="worksList_empty">
        現在、施工実績は準備中です。
    </p>

<?php endif; ?>

</div><!-- /.container -->
</section><!-- /#worksList -->
      </div><!-- /#works -->

    </main><!-- /#main -->
  </div><!-- /#content -->
</div><!-- /#page-wrapper -->

<?php get_template_part('footer2'); ?>