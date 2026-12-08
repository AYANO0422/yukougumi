<?php
/**
 * Company page template
 *
 * @package Understrap
 */

defined( 'ABSPATH' ) || exit;

get_header();

$the_theme = wp_get_theme();
$version = "?ver=" . $the_theme->get( 'Version' );

// 下層ページの表示順
$company_pages = array(
    'company/vision',
    'company/features',
    'company/aboutus',
    'company/history',
    'company/initiatives',
);
?>

<div id="page-wrapper">
  <div id="content" tabindex="-1">
    <main class="site-main" id="main">

      <section id="herohead">
        <div class="overlayer">
          <div class="head_titarea">
            <div class="pageJPTitle">当社について</div>
            <h1 class="pageTitle">COMPANY</h1>
          </div>
        </div>
      </section><!-- /#herohead -->



  <div id="company">      
      <section id="breadcrumb">
	  <div class="container">
	    <div class="row justify-content-center">
		  <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
	    </div><!-- /.row -->
	  </div><!-- /.container -->

      <section id="companyList">
        <div class="container">
          <div class="row companyList_row">

            <?php foreach ( $company_pages as $page_path ) : ?>

              <?php
              $child_page = get_page_by_path( $page_path );

              if ( ! $child_page || 'publish' !== $child_page->post_status ) {
                  continue;
              }

              $page_id = $child_page->ID;
              $page_title = get_the_title( $page_id );
              $page_url = get_permalink( $page_id );

              // アイキャッチ画像
              $page_image = get_the_post_thumbnail_url(
                  $page_id,
                  'large'
              );

              // アイキャッチ画像がない場合
              if ( ! $page_image ) {
                  $page_image = get_stylesheet_directory_uri()
                      . '/img/common/noimage.jpg';
              }

              // 固定ページの抜粋
              $page_description = $child_page->post_excerpt;
              ?>

              <div class="col-6 col-lg-4 companyList_col">

                <a href="<?php echo esc_url( $page_url ); ?>"
                   class="companyCard">

                  <div class="companyCard_img">

                    <img
                      src="<?php echo esc_url( $page_image ); ?>"
                      alt=""
                      loading="lazy"
                    >

                    <div class="companyCard_title">

                      <h2>
                        <?php echo esc_html( $page_title ); ?>
                      </h2>

                      <span class="companyCard_arrow"
                            aria-hidden="true"></span>

                    </div>

                  </div><!-- /.companyCard_img -->

                  <div class="companyCard_description">
                    <p>
                      <?php echo esc_html( $page_description ); ?>
                    </p>
                  </div>

                </a><!-- /.companyCard -->

              </div><!-- /.companyList_col -->

            <?php endforeach; ?>

          </div><!-- /.row -->
        </div><!-- /.container -->
      </section><!-- /#companyList -->
      
      </div><!-- /#company -->
    </main><!-- /#main -->
  </div><!-- /#content -->
</div><!-- /#page-wrapper -->

<?php get_template_part('footer2'); ?>