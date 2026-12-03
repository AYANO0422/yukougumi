<?php
/**
 * The template for displaying all single posts
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
$container = get_theme_mod( 'understrap_container_type' );
$post_type = get_post_type($post);
$obj = get_post_type_object($post_type);
?>

<div id="single-wrapper">
	<div class="" id="content" tabindex="-1">
		<main class="site-main" id="main">
		<section id="herohead">
			  <div class="overlayer">
			  	<div class="head_titarea">
			      <div class="pageJPTitle">お知らせ</div><!-- /.pageJPTitle --> 
			      <h1 class="pageTitle">NEWS</h1><!-- /.pageTitle -->
			    </div><!-- /.head_titarea -->
			</section><!-- /#herohead -->


			<?php 
			if (has_post_thumbnail()):
				$thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'large');
			else:
				$thumb_src[0] = get_stylesheet_directory_uri().'/assets/common/img/nothumbSQ.jpg';
			endif;

			$postTerms = get_the_terms($post->ID,'news_cat');

			?>

			<section id="column">

			<div class="container gx-5">
				<div class="row justify-content-center align-items-center">
					<div class="col-12">
						<div class="columnContentWrapper">
						<div class="titleInfoWrapper">
									<div class="date"><?php the_time('Y.m.d');?></div>
									<h1 class="title"><?php the_title(); ?></h1><!-- /.title -->
								</div><!-- /.titleInfoWrapper -->
						</div><!-- /.columnContentWrapper -->
					</div><!-- /.col-12 -->
				</div><!-- /.row -->
			</div><!-- /.container -->


			<div class="whiteMatt">
		
			<div class="container gx-5">
					<div class="row justify-content-center align-items-center">
						<div class="col-12">
						<div class="kvWrapper">
							<img src="<?php echo $thumb_src[0];?>" alt="<?php echo get_the_title(); ?>">
						</div><!-- /.kvWrapper -->
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->
				
			<div class="container gx-5">
					<div class="row justify-content-center align-items-center">
						<div class="col-12">
						<div class="columnContentWrapper">
							<div class="postContent">
								<?php the_content(); ?>
							</div><!-- /.postContent -->
							</div><!-- /.columnContentWrapper -->
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</div><!-- /.whiteMatt -->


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
				
			</section><!-- /#column -->

			


		</main>
	</div><!-- #content -->
</div><!-- #single-wrapper -->

<?php
get_template_part('footer2');
