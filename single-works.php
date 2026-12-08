<?php
/**
 * Works single template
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


        <?php while ( have_posts() ) : the_post(); ?>

          <?php
          $post_id = get_the_ID();

          // SCF カスタムフィールド
          $area = get_post_meta($post_id, 'area', true);
          $schedule = get_post_meta($post_id, 'schedule', true);
          $client = get_post_meta($post_id, 'client', true);

          // SCF ギャラリーフィールド
          $gallery = function_exists('get_field')
              ? get_field('image', $post_id)
              : get_post_meta($post_id, 'image', true);

          // 画像情報を格納
          $works_images = array();

          if (is_array($gallery)) {

              foreach ($gallery as $image) {

                  $image_url = '';
                  $thumb_url = '';
                  $image_alt = '';

                  // 画像配列の場合
                  if (is_array($image)) {

                      $image_url = $image['url'] ?? '';
                      $thumb_url = $image['sizes']['medium'] ?? $image_url;
                      $image_alt = $image['alt'] ?? '';

                  // 画像IDの場合
                  } elseif (is_numeric($image)) {

                      $image_url = wp_get_attachment_image_url(
                          (int) $image,
                          'large'
                      );

                      $thumb_url = wp_get_attachment_image_url(
                          (int) $image,
                          'medium'
                      );

                      $image_alt = get_post_meta(
                          (int) $image,
                          '_wp_attachment_image_alt',
                          true
                      );

                  // 画像URLの場合
                  } elseif (is_string($image)) {

                      $image_url = $image;
                      $thumb_url = $image;

                  }

                  if ($image_url) {

                      $works_images[] = array(
                          'url'   => $image_url,
                          'thumb' => $thumb_url ?: $image_url,
                          'alt'   => $image_alt ?: get_the_title()
                      );

                  }

              }

          }

          // ギャラリーが未登録の場合はアイキャッチ画像
          if (empty($works_images) && has_post_thumbnail()) {

              $works_images[] = array(
                  'url' => get_the_post_thumbnail_url(
                      $post_id,
                      'large'
                  ),
                  'thumb' => get_the_post_thumbnail_url(
                      $post_id,
                      'medium'
                  ),
                  'alt' => get_the_title()
              );

          }

          // 登録画像の枚数
          $image_count = count($works_images);

          // 施工実績情報
          $works_info = array(
              '地域'   => $area,
              '工期'   => $schedule,
              '発注者' => $client,
          );

          // 未入力の項目を除外
          $works_info = array_filter(
              $works_info,
              function($value) {
                  return is_scalar($value)
                      && trim((string) $value) !== '';
              }
          );
          ?>


          <section id="worksDetail">
            <div class="container">

              <article class="worksDetail_inner">

                <!-- 施工実績タイトル -->
                <div class="worksDetail_header">

                  <h2 class="worksDetail_title">
                    <?php echo esc_html(get_the_title()); ?>
                  </h2>


                  <!-- 地域・工期・発注者 -->
                  <?php if (!empty($works_info)) : ?>

                    <dl class="worksDetail_info">

                      <?php foreach ($works_info as $label => $value) : ?>

                        <div class="worksDetail_infoRow">

                          <dt>
                            <?php echo esc_html($label); ?>
                          </dt>

                          <dd>
                            <?php echo esc_html($value); ?>
                          </dd>

                        </div>

                      <?php endforeach; ?>

                    </dl>

                  <?php endif; ?>

                </div><!-- /.worksDetail_header -->


                <!-- 施工写真 -->
                <?php if ($image_count > 0) : ?>

                  <div class="worksDetail_gallery">

                    <!-- メインスライダー -->
                    <div class="swiper worksMainSwiper">

                      <div class="swiper-wrapper">

                        <?php foreach ($works_images as $image) : ?>

                          <div class="swiper-slide">

                            <img
                              src="<?php echo esc_url($image['url']); ?>"
                              alt="<?php echo esc_attr($image['alt']); ?>"
                            >

                          </div>

                        <?php endforeach; ?>

                      </div><!-- /.swiper-wrapper -->

                    </div><!-- /.worksMainSwiper -->


                    <!-- 写真が2枚以上の場合のみ表示 -->
                    <?php if ($image_count > 1) : ?>

                      <!-- スライド操作ボタン -->
                      <div class="worksSlide_controls">

                        <button
                          type="button"
                          class="worksSlide_prev"
                          aria-label="前の写真"
                        ></button>

                        <div class="worksSlide_pagination"></div>

                        <button
                          type="button"
                          class="worksSlide_next"
                          aria-label="次の写真"
                        ></button>

                      </div><!-- /.worksSlide_controls -->


                      <!-- サムネイルスライダー -->
                      <div class="swiper worksThumbSwiper">

                        <div class="swiper-wrapper">

                          <?php foreach ($works_images as $image) : ?>

                            <div class="swiper-slide">

                              <img
                                src="<?php echo esc_url($image['thumb']); ?>"
                                alt="<?php echo esc_attr($image['alt']); ?>"
                                loading="lazy"
                              >

                            </div>

                          <?php endforeach; ?>

                        </div><!-- /.swiper-wrapper -->

                      </div><!-- /.worksThumbSwiper -->

                    <?php endif; ?>

                  </div><!-- /.worksDetail_gallery -->

                <?php endif; ?>


                <!-- 本文が入力されている場合のみ表示 -->
                <?php if (trim(get_the_content()) !== '') : ?>

                  <div class="worksDetail_content">

                    <?php the_content(); ?>

                  </div><!-- /.worksDetail_content -->

                <?php endif; ?>


                <!-- 一覧へ戻る -->
                <div class="container">
          <div class="row justify-content-center align-items-center">
            <div class="col-12">
              <div class="moreBtnWrapper mt-5 mx-auto">
                <a href="javascript:history.back();" class="moreBtn">
                  <div class="inner">BACK</div><!-- /.inner -->
                  <svg width="36.266" height="9.478" viewBox="0 0 36.266 9.478">
                    <path d="M2521.6,2802.04h34.846l-10.69-8.588" transform="translate(-2521.603 -2793.062)" fill="none" stroke="#fff" stroke-width="2" />
                  </svg>
                </a><!-- /.moreBtn -->
                <div class="matt"></div><!-- /.matt -->
              </div><!-- /.btnWrapper -->
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->

              </article><!-- /.worksDetail_inner -->

            </div><!-- /.container -->
          </section><!-- /#worksDetail -->

        <?php endwhile; ?>

      </div><!-- /#works -->

    </main><!-- /#main -->
  </div><!-- /#content -->
</div><!-- /#page-wrapper -->

<?php get_template_part('footer2'); ?>