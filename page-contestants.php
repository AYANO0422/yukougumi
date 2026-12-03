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
$version = "?ver=" . $the_theme->get( 'Version' );

?>

<div id="page-wrapper">
  <div id="content" tabindex="-1">
    <main class="site-main" id="main">

      <section id="herohead">
        <div class="overlayer">
          <div class="head_titarea">
            <h1 class="pageTitle">Contestant</h1><!-- /.pageTitle -->
            <div class="pageJPTitle">出場者</div><!-- /.pageJPTitle --> 
          </div>  
        </div>
      </section><!-- /#herohead -->

      <section id="detail">
        <div class="container">
          <div class="row justify-content-center">
            <div class="contestantContentWrapper">

              <div class="tab-4">
                <label>
                  <input type="radio" name="tab-4" checked>
                  本大会<br class="sp">出場者
                </label>
                <div>
                  <div class="container">
                    <?php
                      if (is_user_logged_in()):
                          $post_status = array('publish', 'future', 'draft');
                      else:
                          $post_status = 'publish';
                      endif;

                      $args = array(
                          'post_type' => 'contestant', // カスタム投稿名
                          'posts_per_page' => -1, // 表示する数
                          'orderby' => 'date', // ソート方法を指定
                          'order' => 'DESC', // 表示順を指定
                          'post_status' => $post_status,
                          'tax_query' => array(
                              array(
                                  'taxonomy' => 'contestant_cat', // タクソノミーを指定
                                  'field' => 'slug', // スラッグで指定
                                  'terms' => 'main', // カテゴリスラッグ（例: 'category-slug'）
                              ),
                          ),
                      );

                      $my_query = new WP_Query($args);
                      if (!$my_query->have_posts()) { // 記事がない時の処理
                    ?>

                      <p class="preparation">只今準備中です。</p>

                    <?php } else { ?>
                      <h2 class="mincho">本大会出場者</h2>
                      <div class="row justify-content-center">
                        <?php while ($my_query->have_posts()) : $my_query->the_post(); ?>
                          <div class="col-12 col-md-3 newsCol">
                            
                            <ul class="contestantBox">
                              <li class="contestantImgWrapper">
                                <?php $thumb_src = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: get_stylesheet_directory_uri() . '/assets/common/img/nothumbSQ.jpg'; ?>
                                <img class="imgBg" src="<?php echo esc_url($thumb_src); ?>" alt="<?php the_title_attribute(); ?>">
                              </li><!-- /.contestantImgWrapper -->

                              <li class="dscWrapper">
                                <div class="inner">
                                <h3 class="title"><?php the_title(); ?></h3>
                                  <?php if ($field = get_field('affiliation')) : ?>
                                    <p class="affiliation"><?php echo esc_html($field); ?></p>
                                  <?php endif; ?>

                                  <?php if ($flag = get_field('flag')) : ?>
                                    <img src="<?php echo esc_url($flag); ?>" alt="Flag">
                                    <?php 
                                      // 画像IDを取得
                                      $flag_id = attachment_url_to_postid($flag); 
                                      // タイトルを取得して表示
                                      if ($flag_id) : ?>
                                      <p class="country"><?php echo esc_html(get_the_title($flag_id)); ?></p>
                                    <?php endif; ?>
                                  <?php endif; ?>


                                  <?php if ($field = get_field('other')) : ?>
                                    <p class="other"><?php echo esc_html($field); ?></p>
                                  <?php endif; ?>
                                  </div><!-- /.inner -->
                              </li><!-- /.dscWrapper -->
                            </ul><!-- /.contestantBox -->
                          </div><!-- /.col-6 col-md-3 -->
                        <?php endwhile; ?>
                      </div><!-- /.row -->
                      <?php wp_reset_postdata(); ?>
                    <?php } ?>
                  </div><!-- /.container -->
                </div><!-- 本大会出場者の中身ここまで -->

                <label>
                  <input type="radio" name="tab-4">
                  フレッシュマン大会<br class="sp">出場者
                </label>
                <div>
                <div class="container">
                    <?php
                      if (is_user_logged_in()):
                          $post_status = array('publish', 'future', 'draft');
                      else:
                          $post_status = 'publish';
                      endif;

                      $args = array(
                          'post_type' => 'contestant', // カスタム投稿名
                          'posts_per_page' => -1, // 表示する数
                          'orderby' => 'date', // ソート方法を指定
                          'order' => 'DESC', // 表示順を指定
                          'post_status' => $post_status,
                          'tax_query' => array(
                              array(
                                  'taxonomy' => 'contestant_cat', // タクソノミーを指定
                                  'field' => 'slug', // スラッグで指定
                                  'terms' => 'freshman', // カテゴリスラッグ（例: 'category-slug'）
                              ),
                          ),
                      );

                      $my_query = new WP_Query($args);
                      if (!$my_query->have_posts()) { // 記事がない時の処理
                    ?>

                      <p class="preparation">只今準備中です。</p>

                    <?php } else { ?>
                      <h2 class="mincho">フレッシュマン大会<br class="sp">出場者</h2>

                      <div class="row justify-content-center">
                        <?php while ($my_query->have_posts()) : $my_query->the_post(); ?>
                          <div class="col-12 col-md-3 newsCol">
                            
                            <ul class="contestantBox">
                            <li class="contestantImgWrapper">
                                <?php $thumb_src = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: get_stylesheet_directory_uri() . '/assets/common/img/nothumbSQ.jpg'; ?>
                                <img class="imgBg" src="<?php echo esc_url($thumb_src); ?>" alt="<?php the_title_attribute(); ?>">
                              </li><!-- /.contestantImgWrapper -->


                              <li class="dscWrapper">
                                <div class="inner">
                                <h3 class="title"><?php the_title(); ?></h3>
                                  <?php if ($field = get_field('affiliation')) : ?>
                                    <p class="affiliation"><?php echo esc_html($field); ?></p>
                                  <?php endif; ?>

                                  <?php if ($flag = get_field('flag')) : ?>
                                    <img src="<?php echo esc_url($flag); ?>" alt="Flag">
                                    <?php 
                                      // 画像IDを取得
                                      $flag_id = attachment_url_to_postid($flag); 
                                      // タイトルを取得して表示
                                      if ($flag_id) : ?>
                                      <p class="country"><?php echo esc_html(get_the_title($flag_id)); ?></p>
                                    <?php endif; ?>
                                  <?php endif; ?>


                                  <?php if ($field = get_field('other')) : ?>
                                    <p class="other"><?php echo esc_html($field); ?></p>
                                  <?php endif; ?>
                                  </div><!-- /.inner -->
                              </li><!-- /.dscWrapper -->
                            </ul><!-- /.contestantBox -->
                          </div><!-- /.col-6 col-md-3 -->
                        <?php endwhile; ?>
                      </div><!-- /.row -->
                      <?php wp_reset_postdata(); ?>
                    <?php } ?>
                  </div><!-- /.container -->
                </div><!-- フレッシュマン大会出場者の中身ここまで -->
              </div><!-- .tab-4 -->

            </div><!-- /.contestantContentWrapper -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </section><!-- /#detail -->

    </main>
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php get_footer(); ?>
