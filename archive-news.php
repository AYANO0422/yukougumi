<?php
/**
 * The template for displaying News archive pages
 *
 * @package Understrap
 */

defined( 'ABSPATH' ) || exit;

get_header();

$the_theme = wp_get_theme();
$version = '?ver=' . $the_theme->get( 'Version' );
?>

<div id="archive-wrapper">

  <div id="content" tabindex="-1">

    <main class="site-main" id="main">

      <!-- HERO -->
      <section id="herohead">
        <div class="overlayer">
          <div class="head_titarea">
            <div class="pageJPTitle">お知らせ</div>
            <h1 class="pageTitle">NEWS</h1>
          </div>
        </div>
      </section>
      <!-- /#herohead -->


      <!-- NEWS -->
      <section id="news">

        <div class="container newsContainer">

          <!-- CATEGORY NAV -->
          <?php
          $news_archive_url = get_post_type_archive_link( 'news' );

          $news_terms = get_terms( array(
            'taxonomy'   => 'news_cat',
            'hide_empty' => false,
          ) );

          $current_term_id = is_tax( 'news_cat' )
            ? get_queried_object_id()
            : 0;
          ?>

          <nav class="newsCategory" aria-label="お知らせカテゴリー">

            <ul class="newsCategory__list">

              <!-- ALL -->
              <li class="<?php echo is_post_type_archive( 'news' ) ? 'is-active' : ''; ?>">

                <a href="<?php echo esc_url( $news_archive_url ); ?>">
                  ALL
                </a>

              </li>

              <!-- CATEGORY -->
              <?php if ( ! empty( $news_terms ) && ! is_wp_error( $news_terms ) ) : ?>

                <?php foreach ( $news_terms as $term ) : ?>

                  <?php
                  $term_link = get_term_link( $term );

                  if ( is_wp_error( $term_link ) ) {
                    continue;
                  }

                  $active_class = ( $current_term_id === (int) $term->term_id )
                    ? 'is-active'
                    : '';
                  ?>

                  <li class="<?php echo esc_attr( $active_class ); ?>">

                    <a href="<?php echo esc_url( $term_link ); ?>">
                      <?php echo esc_html( $term->name ); ?>
                    </a>

                  </li>

                <?php endforeach; ?>

              <?php endif; ?>

            </ul>

          </nav>
          <!-- /.newsCategory -->


          <!-- NEWS LIST -->
          <?php if ( have_posts() ) : ?>

            <div class="newsList">

              <?php while ( have_posts() ) : the_post(); ?>

                <article <?php post_class( 'newsItem' ); ?>>

                  <a href="<?php the_permalink(); ?>" class="newsItem__link">

                    <div class="newsItem__meta">

                      <time class="newsItem__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?>
                      </time>

                      <?php
                      $post_news_terms = get_the_terms( get_the_ID(), 'news_cat' );

                      if ( $post_news_terms && ! is_wp_error( $post_news_terms ) ) :
                      ?>

                        <ul class="newsItem__category">

                          <?php foreach ( $post_news_terms as $news_term ) : ?>

                            <li>
                              <?php echo esc_html( $news_term->name ); ?>
                            </li>

                          <?php endforeach; ?>

                        </ul>

                      <?php endif; ?>

                    </div>
                    <!-- /.newsItem__meta -->


                    <div class="newsItem__body">

                      <h2 class="newsItem__title">
                        <?php the_title(); ?>
                      </h2>

                      <span class="newsItem__arrow" aria-hidden="true"></span>

                    </div>
                    <!-- /.newsItem__body -->

                  </a>
                  <!-- /.newsItem__link -->

                </article>
                <!-- /.newsItem -->

              <?php endwhile; ?>

            </div>
            <!-- /.newsList -->


            <!-- PAGINATION -->
            <div class="newsPagination">

              <?php understrap_pagination(); ?>

            </div>
            <!-- /.newsPagination -->


          <?php else : ?>

            <div class="newsEmpty">

              <p>現在、お知らせはありません。</p>

            </div>

          <?php endif; ?>

        </div>
        <!-- /.container -->

      </section>
      <!-- /#news -->

    </main>

  </div>
  <!-- /#content -->

</div>
<!-- /#archive-wrapper -->

<?php
get_template_part('footer2');