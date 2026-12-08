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

                <?php while ( have_posts() ) : the_post(); ?>

                  <?php
                  $post_id = get_the_ID();
                  $works_title = get_the_title();
                  $works_url = get_permalink();

                  // アイキャッチ画像
                  $works_image = get_the_post_thumbnail_url(
                      $post_id,
                      'large'
                  );

                  // アイキャッチ画像がない場合
                  if ( ! $works_image ) {
                      $works_image = get_stylesheet_directory_uri()
                          . '/img/common/noimage.jpg';
                  }

                  // カスタムフィールド取得
                  $area = get_post_meta(
                      $post_id,
                      'area',
                      true
                  );

                  $schedule = get_post_meta(
                      $post_id,
                      'schedule',
                      true
                  );
                  ?>

                  <div class="col-6 col-lg-4 worksList_col">

                    <a href="<?php echo esc_url( $works_url ); ?>"
                       class="worksCard">

                      <div class="worksCard_img">

                        <img
                          src="<?php echo esc_url( $works_image ); ?>"
                          alt=""
                          loading="lazy"
                        >

                        <div class="worksCard_title">

                          <h2>
                            <?php echo esc_html( $works_title ); ?>
                          </h2>

                          <span class="worksCard_arrow"
                                aria-hidden="true"></span>

                        </div>

                      </div><!-- /.worksCard_img -->


                      <div class="worksCard_description">

                        <dl class="worksCard_info">

                          <div class="worksCard_infoRow">
                            <dt>地域</dt>
                            <dd>
                              <?php echo esc_html( $area ); ?>
                            </dd>
                          </div>

                          <div class="worksCard_infoRow">
                            <dt>工期</dt>
                            <dd>
                              <?php echo esc_html( $schedule ); ?>
                            </dd>
                          </div>

                        </dl>

                      </div><!-- /.worksCard_description -->

                    </a><!-- /.worksCard -->

                  </div><!-- /.worksList_col -->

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