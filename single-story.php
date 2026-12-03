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

$story_cat = get_the_terms($post->ID,'story_cat');

?>

<div class="" id="single-wrapper">
	<div class="" id="content" tabindex="-1">
		<main class="site-main" id="main">
			<section id="herohead" class="subPage02">
				<div class="container gx-5">
					<div class="row justify-content-center align-items-center gx-5">
						<div class="col-12">
							<div class="pageTitleWrapper">
								<div class="pageJPTitle mincho"><?php echo esc_html(get_post_type_object(get_post_type())->description); ?></div><!-- /.pageJPTitle -->
								<h2 class="pageTitle serif"><?php echo esc_html(get_post_type_object(get_post_type())->en_title); ?></h2><!-- /.pageTitle -->
								<div class="bar"></div><!-- /.bar -->
							</div><!-- /.pageTitleWrapper -->
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->
				<div class="matt"></div><!-- /.matt -->
			</section><!-- /#herohead -->

			<?php 
			if (has_post_thumbnail()):
				$thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'large');
			else:
				$thumb_src[0] = get_stylesheet_directory_uri().'/assets/common/img/nothumb.jpg';
			endif;

			$postTerms = get_the_terms($post->ID,'story_cat');
			$duration = get_field("duration");
			$target = get_field("target");
			$plan = get_field("plan");
			$clients = get_field("clients");
			$issue = get_field("issue");
			$approach = get_field("approach");
			$result = get_field("result");

			$postImgID = get_field("postImgID");
			$postImg =wp_get_attachment_image_src($postImgID,'large');

			?>


			<section id="kv">
				<div class="container">
					<div class="row justify-content-center align-items-center">
						<div class="col-12">
						<div class="kvWrapper">
							<img src="<?php echo $thumb_src[0];?>" alt="<?php echo get_the_title(); ?>">
						</div><!-- /.kvWrapper -->
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->

			</section><!-- /#kv -->




			<section id="story">
				<div class="container">
					<div class="row justify-content-center align-items-center">
						<div class="col-12">
							<div class="storyContentWrapper">
								<div class="titleInfoWrapper">
									<h1 class="title"><?php the_title(); ?></h1><!-- /.title -->

									<?php if ( $postTerms ) {
										
										$count = count($postTerms);
										$loop=0;
									?>
									<div class="termList">
									<?php foreach ( $postTerms as $term ) {
									$loop++;
									if ($count == $loop){ echo $term->name . '';
									} else { echo $term->name . ' | ';}
									}?>
									</div>
									<?php } ?>
									<div class="clients"><?php echo $clients; ?></div><!-- /.clients -->
								</div><!-- /.titleInfoWrapper -->

								<div class="dscBox">
									<?php the_content(); ?>
								</div><!-- /.dscBox -->

								<hr>

								<div class="detailRow">
									<?php if($postImgID){ ?>
										<div class="imgWrapper">
											<img src="<?php echo $postImg[0]; ?>" alt="a">
										</div><!-- /.imgWrapper -->
										<?php } ?>

										<div class="dscWrapper">
											<?php if($duration){ ?>
												<div class="detailWrapper">
													<div class="detailTitle mincho">期間</div><!-- /.detailTitle -->
													<div class="dscBox"><?php echo $duration ?></div><!-- /.dscBox -->
												</div><!-- /.detailWrapper -->
											<?php } ?>

											<?php if($target){ ?>
												<div class="detailWrapper">
													<div class="detailTitle mincho">対象</div><!-- /.detailTitle -->
													<div class="dscBox"><?php echo $target ?></div><!-- /.dscBox -->
												</div><!-- /.detailWrapper -->
											<?php } ?>

											<?php if($issue){ ?>
												<div class="detailWrapper">
													<div class="detailTitle mincho">課題</div><!-- /.detailTitle -->
													<div class="dscBox"><?php echo $issue ?></div><!-- /.dscBox -->
												</div><!-- /.detailWrapper -->
											<?php } ?>

											<?php if($plan){ ?>
												<div class="detailWrapper">
													<div class="detailTitle mincho">提案したプラン</div><!-- /.detailTitle -->
													<div class="dscBox"><?php echo $plan ?></div><!-- /.dscBox -->
												</div><!-- /.detailWrapper -->
											<?php } ?>

											<?php if($approach){ ?>
												<div class="detailWrapper">
													<div class="detailTitle mincho">アプローチ</div><!-- /.detailTitle -->
													<div class="dscBox"><?php echo $approach ?></div><!-- /.dscBox -->
												</div><!-- /.detailWrapper -->
											<?php } ?>

											<?php if($result){ ?>
												<div class="detailWrapper">
													<div class="detailTitle mincho">結果</div><!-- /.detailTitle -->
													<div class="dscBox"><?php echo $result ?></div><!-- /.dscBox -->
												</div><!-- /.detailWrapper -->
											<?php } ?>
										</div><!-- /.dscWrapper -->
								</div><!-- /.detailRow -->

							</div><!-- /.storyContentWrapper -->
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</section><!-- /#story -->


			<section id="pageNav">
	<div class="container">
		<div class="row justify-content-center align-items-center">
			<div class="col-12">
				<nav class="postNav sans post-navigation">
					<div class="row no-gutters nav-links align-items-center justify-content-between">
						<div class="post-nav-inner prevPost inview" data-inview-anime="fadeInUpMin" data-inview-anime-delay="0s">
							<?php
								if ( get_previous_post_link() ) {
									previous_post_link('%link', _x( '<div class="inner">%title</div>
									<svg width="60" height="60" viewBox="0 0 60 60">
									<g transform="translate(-865 -7641)">
										<g transform="translate(865 7641)" fill="#fdfdfd" stroke="#b73a5a" stroke-width="3">
											<circle cx="30" cy="30" r="30" stroke="none"/>
											<circle cx="30" cy="30" r="28.5" fill="none"/>
										</g>
										<path d="M2546.468,2802.039H2521.6l7.628-8.588" transform="translate(-1639.103 4873.048)" fill="none" stroke="#b73a5a" stroke-width="3"/>
									</g>
								</svg>
								
									',
								'Previous post link', 'understrap' )  );
								} ?>
						</div>
						<!--post-nav-inner-->


						<div class="post-nav-inner nextPost inview" data-inview-anime="fadeInUpMin" data-inview-anime-delay="0.2s">
							<?php
								if ( get_next_post_link() ) {
									next_post_link( '%link' ,_x( '<div class="inner">%title</div>													
									<svg width="60" height="60" viewBox="0 0 60 60">
									<g transform="translate(-945 -7641)">
										<g transform="translate(945 7641)" fill="#fdfdfd" stroke="#b73a5a" stroke-width="3">
											<circle cx="30" cy="30" r="30" stroke="none"/>
											<circle cx="30" cy="30" r="28.5" fill="none"/>
										</g>
										<path d="M2521.6,2802.04h24.864l-7.628-8.588" transform="translate(-1559.103 4873.048)" fill="none" stroke="#b73a5a" stroke-width="3"/>
									</g>
								</svg>
								',
								'Next post link', 'understrap' ) );
								}
							?>
						</div>
						<!--post-nav-inner-->
					</div><!-- .nav-links -->
				</nav><!-- .navigation -->
			</div>
		</div>
		<!--row-->
	</div>
	<!--container-->
</section>



			<?php get_template_part("./assets/common/inc/contactSection");?>
		</main>
	</div><!-- #content -->
</div><!-- #single-wrapper -->

<?php
get_footer();
