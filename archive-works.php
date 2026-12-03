<?php
/**
 * The template for displaying archive pages
 *
 * Learn more: https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();


$the_theme = wp_get_theme();
$version = "?ver=".$the_theme->get( 'Version' );

$post_type = get_post_type($post);
$obj = get_post_type_object($post_type);

?>

<div class="" id="archive-wrapper">

	<div id="content" tabindex="-1">


			<main class="site-main" id="main">


			<section id="herohead">
			  <div class="overlayer">
			  	<div class="head_titarea">
			      <div class="pageJPTitle">施工実績</div><!-- /.pageJPTitle --> 
			      <h1 class="pageTitle">WORKS</h1><!-- /.pageTitle -->
			    </div><!-- /.head_titarea -->
			</section><!-- /#herohead -->



			<section id="column">
				<?php
				if (is_user_logged_in()):
				$post_status = array( 'publish', 'future' );
				else:
				$post_status = 'publish';
				endif;

				$args = array(
				'paged'     => get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1,	
				'post_type' => array($post_type), /* カスタム投稿名 */
				'posts_per_page' => 12, /* 表示する数 */
				'orderby' => '',
				'order' => 'DESC' ,//表示順を指定します。
				'post_status' => $post_status
				);
				?>
				      <?php
        $myposts = get_posts($args);
        if (empty($myposts)) { // 記事がない時の処理
      ?>

		<div class="container gx-5">
			<div class="row justify-content-center align-items-center">
				<div class="col-12">
					COMING SOON
				</div><!-- /.col-12 -->
			</div><!-- /.row -->
		</div><!-- /.container -->
      <?php }else{ ?>
				<div class="container columnContainer gx-5">
          <div class="row">
            <?php $my_query = new WP_Query( $args ); ?>
            <?php while ( $my_query->have_posts() ) : $my_query->the_post(); ?>
            <?php if (has_post_thumbnail()):
              $thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'large');
              else:
              $thumb_src[0] = get_stylesheet_directory_uri().'/assets/common/img/nothumbSQ.jpg';
            endif; ?>

            <div class="col-6 col-md-4 columnCol">
              <article class="columnBox">
                <div class="columnImgWrapper">
                  <a href="<?php the_permalink(); ?>" class="imgWrapper">
										<img class="imgBg" src="<?php echo $thumb_src[0]; ?>">
                  </a><!-- /.imgWrapper -->
                </div><!-- /.columnImgWrapper -->

                <div class="dscWrapper">
                  <div class="date"><?php the_time('Y.m.d');?></div>
                  <a href="<?php the_permalink(); ?>" class="title">
                    <div class="inner"><?php the_title(); ?></div><!-- /.inner -->
                  </a><!-- /.title -->

									<?php
                      $terms = get_the_terms($post->ID, 'news_cat');
                        if ( $terms ) {
                          echo '<ul class="duration">';
                          foreach ( $terms as $term ) {
                          $term_link = get_term_link( $term );
                          echo '<li><a href="'.esc_url( $term_link ).'">'.$term->name.'</a></li>';
                          }
                        echo '</ul>';
                        }
                    ?> 
                </div><!-- /.dscWrapper -->
              </article><!-- /.columnBox -->
            </div><!-- /.col-6 col-md-4 -->
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
            </div><!-- /.row -->
        </div><!-- /.container -->

				<?php } ?>
			</section><!-- /#column -->
			</main>

			<?php
			// Display the pagination component.
			understrap_pagination();
			?>


	</div><!-- #content -->

</div><!-- #archive-wrapper -->

<?php
get_template_part('footer2');
