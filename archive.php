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
$cat = get_the_category();

?>

<div class="" id="archive-wrapper">

	<div id="content" tabindex="-1">


			<main class="site-main" id="main">


			<section id="herohead">
				<div class="overlayer">
					<div class="head_titarea">
						<h1 class="pageTitle"><?php echo esc_html(get_post_type_object(get_post_type())->en_title); ?></h1><!-- /.pageTitle -->
						<div class="pageJPTitle"><?php echo esc_html(get_post_type_object(get_post_type())->description); ?></div><!-- /.pageJPTitle --> 
						
					</div>  
				</div>
			</section><!-- /#herohead -->


			<section id="column">
			<div class="container columnContainer gx-5">
			<div class="row">
			<div class="category_tit"><span>Category</span><br /><?php single_cat_title(); ?></div>

			


			
  


    <?php if(have_posts()): ?>
      <?php while(have_posts()):the_post(); ?>

			<div class="col-6 col-md-4 columnCol">
              <article class="columnBox">
                <div class="columnImgWrapper">

                  <a href="<?php the_permalink(); ?>" class="imgWrapper">
									<?php if (has_post_thumbnail()) : ?>
									<?php the_post_thumbnail(); ?>
									<?php else: ?>
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/nothumbSQ.jpg" alt="">
									<?php endif; ?>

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
    <?php endif; ?>



		</div><!-- /.row -->
      </div><!-- /.container -->
			</section>


	



			</main>

			<?php
			// Display the pagination component.
			understrap_pagination();
			?>


	</div><!-- #content -->

</div><!-- #archive-wrapper -->

<?php
get_footer();
